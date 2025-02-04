<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if the table already exists
        if (Schema::hasTable('players')) {
            Schema::table('players', function (Blueprint $table) {
                $table->unsignedBigInteger('group_id')->nullable()->change(); // Make group_id nullable
            });
        } else {
            // Create the table if it doesn't exist
            Schema::create('players', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->text('address')->nullable(); 
                $table->string('gender')->nullable();
                $table->string('phoneno')->nullable()->limit(10);
                $table->date('dob')->nullable();
                $table->foreignId('group_id')->nullable()->constrained()->cascadeOnDelete();
                $table->text('qualification')->nullable();
                $table->timestamps();
    
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            });
        }
    }
    
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};

