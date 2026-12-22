<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->unsignedInteger('cost')->default(0)->after('price');
        });

        Schema::table('sale_items', function (Blueprint $t) {
            $t->unsignedInteger('cost')->default(0)->after('price');
        });

        Schema::table('sales', function (Blueprint $t) {
            $t->string('payment_method', 10)->default('cash')->after('code');
            $t->unsignedInteger('qris_amount')->default(0)->after('total');
        });

        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('superadmin')->after('email');
        });

        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->date('date');
            $t->string('category', 50);
            $t->string('description')->nullable();
            $t->unsignedInteger('amount');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
        Schema::table('sales', fn (Blueprint $t) => $t->dropColumn(['payment_method', 'qris_amount']));
        Schema::table('sale_items', fn (Blueprint $t) => $t->dropColumn('cost'));
        Schema::table('products', fn (Blueprint $t) => $t->dropColumn('cost'));
    }
};
