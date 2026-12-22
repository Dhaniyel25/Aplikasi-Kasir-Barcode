<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->dateTime('opened_at');
            $t->dateTime('closed_at')->nullable();
            $t->unsignedInteger('opening_cash')->default(0);
            $t->unsignedInteger('closing_cash')->nullable();
            $t->integer('expected_cash')->nullable();
            $t->integer('difference')->nullable();
            $t->string('note', 200)->nullable();
            $t->json('summary')->nullable();
            $t->timestamps();
        });

        Schema::table('sales', function (Blueprint $t) {
            $t->foreignId('shift_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $t->foreignId('void_shift_id')->nullable()->after('shift_id')->constrained('shifts')->nullOnDelete();
        });

        Schema::table('sale_returns', function (Blueprint $t) {
            $t->foreignId('shift_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sale_returns', fn (Blueprint $t) => $t->dropConstrainedForeignId('shift_id'));
        Schema::table('sales', function (Blueprint $t) {
            $t->dropConstrainedForeignId('void_shift_id');
            $t->dropConstrainedForeignId('shift_id');
        });
        Schema::dropIfExists('shifts');
    }
};
