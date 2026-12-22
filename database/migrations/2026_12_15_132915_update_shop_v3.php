<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $t) {
            $t->string('status', 10)->default('paid')->after('payment_method');
            $t->string('void_reason')->nullable()->after('change_amount');
            $t->timestamp('voided_at')->nullable()->after('void_reason');
        });

        Schema::table('sale_items', function (Blueprint $t) {
            $t->unsignedInteger('returned_qty')->default(0)->after('qty');
        });

        Schema::create('sale_returns', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('sale_id')->constrained();
            $t->unsignedInteger('refund_amount');
            $t->string('refund_method', 10)->default('cash');
            $t->boolean('restock')->default(true);
            $t->string('reason')->nullable();
            $t->timestamps();
        });

        Schema::create('sale_return_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sale_return_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sale_item_id')->constrained();
            $t->foreignId('product_id')->constrained();
            $t->string('name');
            $t->unsignedInteger('qty');
            $t->unsignedInteger('price');
            $t->unsignedInteger('cost');
            $t->unsignedInteger('subtotal');
            $t->boolean('restocked')->default(true);
            $t->timestamps();
        });

        Schema::create('purchases', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('supplier', 100)->nullable();
            $t->date('date');
            $t->unsignedInteger('total');
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::create('purchase_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('purchase_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->string('name');
            $t->unsignedInteger('qty');
            $t->unsignedInteger('cost');
            $t->unsignedInteger('subtotal');
            $t->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('type', 12);
            $t->integer('qty');
            $t->integer('stock_after');
            $t->unsignedInteger('unit_cost')->nullable();
            $t->string('ref')->nullable();
            $t->string('note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('sale_return_items');
        Schema::dropIfExists('sale_returns');
        Schema::table('sale_items', fn (Blueprint $t) => $t->dropColumn('returned_qty'));
        Schema::table('sales', fn (Blueprint $t) => $t->dropColumn(['status', 'void_reason', 'voided_at']));
    }
};
