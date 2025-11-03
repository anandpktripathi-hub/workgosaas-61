<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('type',20);
            $table->string('avatar')->default(config('chatify.user_avatar.default'));
            $table->string('lang',100);
            $table->integer('created_by')->default(0);
            $table->integer('plan')->nullable();
            $table->integer('requested_plan')->default(0);
            $table->integer('delete_status')->default(1);
            $table->date('plan_expire_date')->nullable();
            $table->integer('is_active')->default(1);
            $table->boolean('active_status')->default(0);
            $table->string('messenger_color')->default('#2180f3');
            $table->boolean('dark_mode')->default(0);
            $table->float('storage_limit')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
