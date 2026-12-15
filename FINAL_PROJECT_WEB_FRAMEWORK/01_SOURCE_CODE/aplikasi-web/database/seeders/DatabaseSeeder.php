<?php

namespace Database\Seeders;

use App\Models\Action;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Incident;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds demo users, the case data from the AETHER desktop app (380 incidents, 5 assets, 20 actions)
 * and example spare part stock. Safe to run once on an empty database.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->users();
            $this->caseData();
            $this->inventory();
        });
    }

    private function users(): void
    {
        // Demo accounts. On a public deployment set SEED_PASSWORD to a strong value before seeding.
        $password = env('SEED_PASSWORD', 'password');
        foreach ([
            ['Admin AETHER', 'admin@aether.test', 'admin'],
            ['Staff AETHER', 'staff@aether.test', 'staff'],
            ['Viewer AETHER', 'viewer@aether.test', 'viewer'],
        ] as [$name, $email, $role]) {
            User::firstOrCreate(['email' => $email], ['name' => $name, 'password' => $password, 'role' => $role]);
        }
    }

    private function caseData(): void
    {
        $seed = json_decode(file_get_contents(database_path('seeders/data/aether_seed.json')), true, 512, JSON_THROW_ON_ERROR);

        $assetIds = [];
        foreach ($seed['assets'] as $a) {
            $asset = Asset::firstOrCreate(['tag' => $a['tag']], [
                'name' => $a['name'], 'type' => $a['type'], 'plant_unit' => $a['plantUnit'], 'criticality' => $a['criticality'],
            ]);
            $assetIds[$a['tag']] = $asset->id;
        }

        $incidentIds = [];
        foreach (array_chunk($seed['incidents'], 100) as $chunk) {
            foreach ($chunk as $i) {
                $incident = Incident::firstOrCreate(['source_serial_no' => $i['sourceSerialNo']], [
                    'mto_no' => $i['mtoNo'],
                    'plant' => $i['plant'],
                    'tag_number' => $i['tagNumber'],
                    'asset_id' => $assetIds[$i['tagNumber']] ?? null,
                    'title' => mb_substr($i['title'], 0, 255),
                    'component' => $i['component'],
                    'failure_mechanism' => $i['failureMechanism'],
                    'status' => $i['status'],
                    'occurred_on' => $i['occurredOn'],
                    'downtime_hours' => $i['downtimeHours'],
                    'actual_loss_kusd' => $i['actualLossKUsd'],
                    'pre_risk' => $i['preRisk'],
                ]);
                $incidentIds[$i['sourceSerialNo']] = $incident->id;
            }
        }

        foreach ($seed['actions'] as $a) {
            if (! isset($incidentIds[$a['incidentSerialNo']])) {
                continue;
            }
            Action::firstOrCreate(
                ['incident_id' => $incidentIds[$a['incidentSerialNo']], 'description' => $a['description']],
                ['owner' => $a['owner'], 'target_date' => $a['targetDate'], 'status' => $a['status']]
            );
        }
    }

    /** Example spare parts. These are demo values written for this project, not case data. */
    private function inventory(): void
    {
        if (Item::exists()) {
            return;
        }

        $cats = collect([
            'Bearings' => 'Rolling and journal bearings',
            'Seals' => 'Mechanical seals and gaskets',
            'Instrumentation' => 'Sensors, switches and transmitters',
            'Lubrication' => 'Oils, greases and filters',
            'Electrical' => 'Motors, fuses and drives',
        ])->mapWithKeys(fn ($d, $n) => [$n => Category::create(['name' => $n, 'description' => $d])->id]);

        // sku, name, category, unit, opening, minimum, price, location
        $items = [
            ['BRG-6310', 'Ball bearing 6310', 'Bearings', 'pcs', 12, 4, 45.00, 'A-01'],
            ['BRG-JNL-01', 'Journal bearing set, centrifugal compressor', 'Bearings', 'set', 3, 2, 1850.00, 'A-02'],
            ['BRG-NU312', 'Cylindrical roller bearing NU312', 'Bearings', 'pcs', 6, 3, 120.00, 'A-03'],
            ['SEA-MS-35', 'Mechanical seal 35 mm', 'Seals', 'set', 5, 3, 640.00, 'B-01'],
            ['SEA-GSK-SW', 'Spiral wound gasket 6 in', 'Seals', 'pcs', 30, 10, 18.50, 'B-02'],
            ['SEA-ORING-K', 'O-ring kit, FKM', 'Seals', 'kit', 8, 4, 32.00, 'B-03'],
            ['INS-VIB-01', 'Vibration probe with cable', 'Instrumentation', 'pcs', 4, 2, 410.00, 'C-01'],
            ['INS-FLOW-SW', 'Seal flush flow switch', 'Instrumentation', 'pcs', 2, 2, 275.00, 'C-02'],
            ['INS-TT-100', 'RTD temperature sensor PT100', 'Instrumentation', 'pcs', 15, 5, 38.00, 'C-03'],
            ['LUB-ISO68', 'Lube oil ISO VG 68, 20 L', 'Lubrication', 'drum', 10, 4, 95.00, 'D-01'],
            ['LUB-FLT-02', 'Lube oil filter element', 'Lubrication', 'pcs', 9, 6, 27.00, 'D-02'],
            ['LUB-GRS-EP2', 'EP2 grease cartridge', 'Lubrication', 'pcs', 40, 15, 4.50, 'D-03'],
            ['ELC-FUSE-63', 'Fuse 63 A', 'Electrical', 'pcs', 25, 10, 6.20, 'E-01'],
            ['ELC-VFD-15', 'Variable frequency drive 15 kW', 'Electrical', 'pcs', 1, 1, 2300.00, 'E-02'],
        ];

        $admin = User::where('email', 'admin@aether.test')->first();
        // Use incidents that happened in 2026 so every issue is dated on or after its incident and after the opening receipt.
        $incidents = Incident::whereDate('occurred_on', '>=', '2026-02-11')->whereDate('occurred_on', '<=', now()->toDateString())
            ->orderBy('occurred_on')->limit(40)->get(['id', 'occurred_on']);

        foreach ($items as $n => [$sku, $name, $cat, $unit, $open, $min, $price, $loc]) {
            $item = Item::create(['sku' => $sku, 'name' => $name, 'category_id' => $cats[$cat], 'unit' => $unit,
                'stock' => 0, 'min_stock' => $min, 'unit_price' => $price, 'location' => $loc]);

            $stock = $open + 2; // opening receipt plus one extra receipt, then some issues below
            StockTransaction::create(['item_id' => $item->id, 'user_id' => $admin->id, 'type' => 'in', 'quantity' => $open,
                'trans_date' => '2026-01-05', 'note' => 'Opening stock']);
            StockTransaction::create(['item_id' => $item->id, 'user_id' => $admin->id, 'type' => 'in', 'quantity' => 2,
                'trans_date' => '2026-02-10', 'note' => 'Replenishment']);

            $issue = min($stock, ($n % 4) + 1 + ($n % 3 === 0 ? $min : 0));
            if ($issue > 0) {
                $inc = $incidents->count() ? $incidents[$n % $incidents->count()] : null;
                StockTransaction::create(['item_id' => $item->id, 'incident_id' => $inc?->id,
                    'user_id' => $admin->id, 'type' => 'out', 'quantity' => $issue,
                    'trans_date' => $inc?->occurred_on?->toDateString() ?? '2026-03-15',
                    'note' => 'Issued for corrective maintenance']);
                $stock -= $issue;
            }
            $item->update(['stock' => $stock]);
        }
    }
}
