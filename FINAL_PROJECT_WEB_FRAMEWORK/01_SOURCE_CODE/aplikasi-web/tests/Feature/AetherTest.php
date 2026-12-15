<?php

namespace Tests\Feature;

use App\Models\Action;
use App\Models\Category;
use App\Models\Incident;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use App\Services\PriorityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AetherTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function item(int $stock = 10): Item
    {
        $cat = Category::firstOrCreate(['name' => 'Bearings']);

        return Item::create(['sku' => 'S'.uniqid(), 'name' => 'Test item', 'category_id' => $cat->id, 'unit' => 'pcs',
            'stock' => $stock, 'min_stock' => 2, 'unit_price' => 10]);
    }

    private function incident(array $o = []): Incident
    {
        return Incident::create($o + ['plant' => 'ZCU', 'tag_number' => 'PU-1', 'title' => 'Seal leak', 'status' => 'NEW REGISTERED']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/items')->assertRedirect('/login');
    }

    public function test_login_and_wrong_password(): void
    {
        $u = User::factory()->create(['password' => 'secret-pass', 'role' => 'staff']);
        $this->post('/login', ['email' => $u->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $u->email, 'password' => 'secret-pass'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($u);
    }

    public function test_register_creates_viewer_even_if_role_is_posted(): void
    {
        $this->post('/register', ['name' => 'N', 'email' => 'n@x.test', 'password' => 'password1', 'password_confirmation' => 'password1', 'role' => 'admin']);
        $this->assertSame('viewer', User::where('email', 'n@x.test')->first()->role);
    }

    public function test_dashboard_renders_for_every_role(): void
    {
        foreach (['admin', 'staff', 'viewer'] as $role) {
            $this->incident();
            $this->actingAs($this->user($role))->get('/dashboard')->assertOk()->assertSee('Dashboard');
        }
    }

    public function test_viewer_can_read_but_not_write(): void
    {
        $v = $this->user('viewer');
        $item = $this->item();
        $this->actingAs($v)->get('/items')->assertOk();
        $this->actingAs($v)->get("/items/{$item->id}")->assertOk();
        $this->actingAs($v)->get('/items/create')->assertForbidden();
        $this->actingAs($v)->post('/items', [])->assertForbidden();
        $this->actingAs($v)->delete("/items/{$item->id}")->assertForbidden();
        $this->actingAs($v)->get('/categories')->assertForbidden();
        $this->actingAs($v)->get('/users')->assertForbidden();
    }

    public function test_only_admin_manages_users(): void
    {
        $this->actingAs($this->user('staff'))->get('/users')->assertForbidden();
        $this->actingAs($this->user('admin'))->get('/users')->assertOk();
    }

    public function test_item_crud_and_validation(): void
    {
        $s = $this->user('staff');
        $cat = Category::create(['name' => 'Seals']);
        $this->actingAs($s)->post('/items', ['sku' => '', 'name' => ''])->assertSessionHasErrors(['sku', 'name', 'category_id']);
        $this->actingAs($s)->post('/items', ['sku' => 'A1', 'name' => 'Seal', 'category_id' => $cat->id, 'unit' => 'pcs',
            'stock' => 5, 'min_stock' => 1, 'unit_price' => 9.5])->assertRedirect('/items');
        $item = Item::where('sku', 'A1')->firstOrFail();
        $this->actingAs($s)->post('/items', ['sku' => 'A1', 'name' => 'Dup', 'category_id' => $cat->id, 'unit' => 'pcs',
            'stock' => 1, 'min_stock' => 1, 'unit_price' => 1])->assertSessionHasErrors('sku');
        $this->actingAs($s)->put("/items/{$item->id}", ['sku' => 'A1', 'name' => 'Seal v2', 'category_id' => $cat->id, 'unit' => 'pcs',
            'min_stock' => 1, 'unit_price' => 9.5, 'stock' => 999])->assertRedirect();
        $item->refresh();
        $this->assertSame('Seal v2', $item->name);
        $this->assertSame(5, $item->stock, 'stock must not change through the edit form');
        $this->actingAs($s)->delete("/items/{$item->id}")->assertRedirect('/items');
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_stock_out_updates_stock_and_cannot_go_negative(): void
    {
        $s = $this->user('staff');
        $item = $this->item(5);
        $base = ['item_id' => $item->id, 'type' => 'out', 'trans_date' => now()->toDateString()];

        $this->actingAs($s)->post('/transactions', $base + ['quantity' => 3])->assertRedirect('/transactions');
        $this->assertSame(2, $item->fresh()->stock);

        $this->actingAs($s)->post('/transactions', $base + ['quantity' => 3])->assertSessionHasErrors('quantity');
        $this->assertSame(2, $item->fresh()->stock);

        $this->actingAs($s)->post('/transactions', ['type' => 'in', 'quantity' => 4] + $base)->assertRedirect();
        $this->assertSame(6, $item->fresh()->stock);
    }

    public function test_deleting_a_transaction_reverses_stock(): void
    {
        $s = $this->user('staff');
        $item = $this->item(5);
        $this->actingAs($s)->post('/transactions', ['item_id' => $item->id, 'type' => 'out', 'quantity' => 2, 'trans_date' => now()->toDateString()]);
        $tx = StockTransaction::firstOrFail();
        $this->actingAs($s)->delete("/transactions/{$tx->id}")->assertSessionHas('success');
        $this->assertSame(5, $item->fresh()->stock);
    }

    public function test_item_with_transactions_cannot_be_deleted_and_category_with_items_neither(): void
    {
        $s = $this->user('staff');
        $item = $this->item(5);
        $this->actingAs($s)->post('/transactions', ['item_id' => $item->id, 'type' => 'in', 'quantity' => 1, 'trans_date' => now()->toDateString()]);
        $this->actingAs($s)->delete("/items/{$item->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('items', ['id' => $item->id]);
        $this->actingAs($s)->delete("/categories/{$item->category_id}")->assertSessionHas('error');
    }

    public function test_incident_crud_validation_and_cascade_delete(): void
    {
        $s = $this->user('staff');
        $this->actingAs($s)->post('/incidents', ['title' => ''])->assertSessionHasErrors(['title', 'plant', 'tag_number', 'status']);
        $this->actingAs($s)->post('/incidents', ['plant' => 'ZCU', 'tag_number' => 'X-1', 'title' => 'Vibration', 'status' => 'BAD'])->assertSessionHasErrors('status');
        $this->actingAs($s)->post('/incidents', ['plant' => 'ZCU', 'tag_number' => 'X-1', 'title' => 'Vibration', 'status' => 'RCA PROCESS',
            'downtime_hours' => -1])->assertSessionHasErrors('downtime_hours');
        $this->actingAs($s)->post('/incidents', ['plant' => 'ZCU', 'tag_number' => 'X-1', 'title' => 'Vibration', 'status' => 'RCA PROCESS',
            'downtime_hours' => 12.5, 'actual_loss_kusd' => 300])->assertRedirect();
        $i = Incident::firstOrFail();
        $this->assertSame($s->id, $i->user_id);
        $this->actingAs($s)->get("/incidents/{$i->id}")->assertOk()->assertSee('Medium');

        $this->actingAs($s)->post('/actions', ['incident_id' => $i->id, 'description' => 'Fix', 'owner' => 'REL-1', 'status' => 'Open'])->assertRedirect();
        $this->assertSame(1, Action::count());
        $this->actingAs($s)->delete("/incidents/{$i->id}")->assertRedirect('/incidents');
        $this->assertSame(0, Action::count(), 'actions are deleted with the incident');
    }

    public function test_action_must_reference_existing_incident(): void
    {
        $this->actingAs($this->user('staff'))->post('/actions', ['incident_id' => 999, 'description' => 'x', 'owner' => 'o', 'status' => 'Open'])
            ->assertSessionHasErrors('incident_id');
    }

    public function test_incident_search_and_filter(): void
    {
        $this->incident(['title' => 'Alpha leak', 'tag_number' => 'AA-1', 'plant' => 'ARP']);
        $this->incident(['title' => 'Beta trip', 'tag_number' => 'BB-1', 'plant' => 'ZCU', 'status' => 'RISK CLOSED']);
        $u = $this->user('viewer');
        $this->actingAs($u)->get('/incidents?q=Alpha')->assertSee('Alpha leak')->assertDontSee('Beta trip');
        $this->actingAs($u)->get('/incidents?status=RISK+CLOSED')->assertSee('Beta trip')->assertDontSee('Alpha leak');
        $this->actingAs($u)->get('/incidents?plant=ARP')->assertSee('Alpha leak')->assertDontSee('Beta trip');
    }

    public function test_reports_and_csv_export(): void
    {
        $this->incident(['title' => '=cmd()']);
        $u = $this->user('viewer');
        $this->actingAs($u)->get('/reports')->assertOk();
        $this->actingAs($u)->get('/reports?from=2026-02-01&to=2026-01-01')->assertSessionHasErrors('to');
        $res = $this->actingAs($u)->get('/reports/export/incidents')->assertOk();
        $csv = $res->streamedContent();
        $this->assertStringContainsString("'=cmd()", $csv, 'formula text is neutralised');
        $this->actingAs($u)->get('/reports/export/secrets')->assertNotFound();
    }

    public function test_admin_cannot_demote_or_delete_self(): void
    {
        $a = $this->user('admin');
        $this->actingAs($a)->put("/users/{$a->id}", ['name' => 'A', 'email' => $a->email, 'role' => 'viewer'])->assertSessionHasErrors('role');
        $this->actingAs($a)->delete("/users/{$a->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $a->id]);
    }

    public function test_priority_rule(): void
    {
        $mk = fn ($d, $l) => new Incident(['downtime_hours' => $d, 'actual_loss_kusd' => $l]);
        $this->assertSame('Critical', PriorityService::evaluate($mk(30, 1584))['category']);
        $this->assertSame('High', PriorityService::evaluate($mk(10, 300))['category']); // 2 + 2 = 4 points
        $this->assertSame('Medium', PriorityService::evaluate($mk(10, null))['category']); // 2 points
        $this->assertSame('Low', PriorityService::evaluate($mk(0, 0))['category']);
        $this->assertSame('Not rated', PriorityService::evaluate($mk(null, null))['category']);
        $this->assertSame(0, PriorityService::evaluate($mk(null, null))['points']);
    }

    public function test_every_page_renders_for_admin(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->first();
        $incident = Incident::whereHas('actions')->first();
        $item = Item::first();
        $action = Action::first();
        $asset = \App\Models\Asset::first();
        $category = Category::first();
        $paths = ['/dashboard', '/incidents', '/incidents/create', "/incidents/{$incident->id}", "/incidents/{$incident->id}/edit",
            '/items', '/items?low=1&q=a', '/items/create', "/items/{$item->id}", "/items/{$item->id}/edit",
            '/assets', '/assets/create', "/assets/{$asset->id}", "/assets/{$asset->id}/edit",
            '/actions', '/actions?status=Open', '/actions/create?incident=1', "/actions/{$action->id}/edit",
            '/transactions', '/transactions/create?item=1&type=out', '/categories', '/categories/create', "/categories/{$category->id}/edit",
            '/users', '/users/create', "/users/{$admin->id}/edit", '/reports', '/reports?from=2025-01-01&to=2026-12-31',
            '/reports/export/items', '/reports/export/transactions'];
        foreach ($paths as $path) {
            $r = $this->actingAs($admin)->get($path);
            $this->assertSame(200, $r->getStatusCode(), "GET {$path} returned {$r->getStatusCode()}");
        }
    }
}
