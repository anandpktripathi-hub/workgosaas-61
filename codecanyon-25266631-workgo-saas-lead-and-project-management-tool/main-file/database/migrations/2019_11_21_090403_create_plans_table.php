<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'plans',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('name', 100)->unique();
                $table->float('price', 25, 2)->nullable();
                $table->string('duration', 100);
                $table->integer('max_users')->default(0);
                $table->integer('max_clients')->default(0);
                $table->integer('max_projects')->default(0);
                $table->float('storage_limit')->default(0);
                $table->string('enable_chatgpt')->default('off');
                $table->text('description')->nullable();
                $table->string('image')->nullable();
                $table->timestamps();
            }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plans');
    }
}
