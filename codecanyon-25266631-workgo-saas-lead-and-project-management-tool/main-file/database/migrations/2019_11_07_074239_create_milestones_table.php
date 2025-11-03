<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMilestonesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('milestones', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->integer('project_id')->default('0');
                $table->string('title');
                $table->string('status');
                $table->string('progress')->nullable();
                $table->double('cost', 15, 2)->default('0.00');
                $table->string('start_date')->nullable();
                $table->string('due_date')->nullable();
                $table->text('description')->nullable();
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
        Schema::dropIfExists('milestones');
    }
}
