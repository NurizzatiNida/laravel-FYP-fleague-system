<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttendancesTable extends Migration
{
    public function up()
    { 
        if (!Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('player_id')->constrained('players')->onDelete('cascade');
                $table->foreignId('training_id')->nullable()->constrained('trainings')->onDelete('cascade');
                $table->foreignId('match_id')->nullable()->constrained('matches')->onDelete('cascade');
                $table->string('player_name')->nullable(); // Add player name
                $table->string('group_name')->nullable();  // Add group name
                $table->string('training_name')->nullable();
                $table->string('match_name')->nullable();
                $table->enum('attendance', ['Present', 'Absent'])->default('Absent');
                $table->date('date')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};
