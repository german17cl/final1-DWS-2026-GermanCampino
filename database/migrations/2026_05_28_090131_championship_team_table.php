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
        //
        Schema::create('championship_team', function (Blueprint $table){
            $table->id();

            $table->string('championship');
            $table->string('team');

            $table->foreignId('championship_id')
                ->constrained()
                ->onDelete('cascade');


            $table->foreignId('team_id')
                ->constrained()
                ->onDelete('cascade');

            //Pivot

            $table->integer('points')->nullable();
            
            $table->timestamps();


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::dropIfExists('championship_team');
    }
};
