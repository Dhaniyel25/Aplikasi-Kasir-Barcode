<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80)->unique();
            $t->timestamps();
        });

        Schema::table('products', function (Blueprint $t) {
            $t->foreignId('category_id')->nullable()->after('name')->constrained()->nullOnDelete();
            $t->unsignedInteger('min_stock')->default(5)->after('stock');
        });

        Schema::table('sales', function (Blueprint $t) {
            $t->unsignedInteger('discount')->default(0)->after('total');
        });

        Schema::table('sale_items', function (Blueprint $t) {
            $t->unsignedInteger('discount')->default(0)->after('qty');
        });
    }

    public function down(): void
    {
        Schema::table('sale_items', fn (Blueprint $t) => $t->dropColumn('discount'));
        Schema::table('sales', fn (Blueprint $t) => $t->dropColumn('discount'));
        Schema::table('products', function (Blueprint $t) {
            $t->dropConstrainedForeignId('category_id');
            $t->dropColumn('min_stock');
        });
        Schema::dropIfExists('categories');
    }
};
