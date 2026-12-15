<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 40)->unique();
            $table->string('name', 150);
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('unit', 20)->default('pcs');
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('min_stock')->default(0);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->string('location', 100)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('tag', 40)->unique();
            $table->string('name', 150);
            $table->string('type', 80)->nullable();
            $table->string('plant_unit', 100)->nullable();
            $table->string('criticality', 20)->nullable();
            $table->timestamps();
        });

        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('source_serial_no')->nullable()->unique();
            $table->string('mto_no', 40)->nullable();
            $table->string('plant', 20);
            $table->string('tag_number', 40);
            $table->foreignId('asset_id')->nullable()->constrained('assets')->nullOnDelete();
            $table->string('title', 255);
            $table->string('component', 100)->nullable();
            $table->string('failure_mechanism', 100)->nullable();
            $table->string('status', 30)->default('NEW REGISTERED');
            $table->date('occurred_on')->nullable();
            $table->decimal('downtime_hours', 10, 2)->nullable();
            $table->decimal('actual_loss_kusd', 14, 2)->nullable();
            $table->string('pre_risk', 10)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('status');
            $table->index('plant');
            $table->index('occurred_on');
        });

        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->foreignId('incident_id')->nullable()->constrained('incidents')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type', 3); // in | out
            $table->unsignedInteger('quantity');
            $table->date('trans_date');
            $table->string('note', 255)->nullable();
            $table->timestamps();
            $table->index('trans_date');
        });

        Schema::create('actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained('incidents')->cascadeOnDelete();
            $table->string('description', 500);
            $table->string('owner', 100);
            $table->date('target_date')->nullable();
            $table->string('status', 20)->default('Open'); // Open | In Progress | Closed
            $table->timestamps();
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actions');
        Schema::dropIfExists('stock_transactions');
        Schema::dropIfExists('incidents');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
    }
};
