<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        if (!Schema::hasTable('matches')) {
            Schema::create('matches', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->date('date');
                $table->foreignId('time_id')->constrained('times')->cascadeOnDelete();
                $table->foreignId('group_id')->constrained()->cascadeOnDelete();
                $table->text('description')->nullable();
                $table->string('venue');
                $table->text('image')->nullable(); // Use TEXT to store multiple image paths as JSON
                $table->string('Remark')->nullable();
                $table->string('status')->nullable();
                $table->string('result')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->timestamps();

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('matches');
    }
};

