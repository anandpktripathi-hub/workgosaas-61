<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->integer('trial')->default(0)->after('image');
            $table->string('trial_days')->nullable()->after('trial');
            $table->integer('is_enabled')->default(1)->after('trial_days');
            $table->float('price', 30, 2)->default('0.00')->nullable()->change()->after('is_enabled');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
            $table->integer('is_login_enable')->default(1)->after('active_status');
            $table->integer('is_trial_done')->default(0)->after('is_login_enable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            //
        });
    }
};
