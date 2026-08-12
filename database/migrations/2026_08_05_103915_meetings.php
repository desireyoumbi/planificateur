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
        Schema::create('meetings' , function(Blueprint $table){
            $table->id();
            $table->string('title');
            $table->string('description')->nullable();
            $table->enum('day_of_week',['Lundi','Mardi','Mercredi','Jeudi','Vendredi','Samedi','Dimanche']);
            $table->enum('week_pattern',['weekly','premier_lundi','premier_mardi','premier_mercredi','premier_jeudi','premier_vendredi','premier_samedi','premier_dimanche',
              'deuxieme_lundi','deuxieme_mardi','deuxieme_mercredi','deuxieme_jeudi','deuxieme_vendredi','deuxieme_samedi','deuxieme_dimanche',
              'troisieme_lundi','troisieme_mardi','troisieme_mercredi','troisieme_jeudi','troisieme_vendredi','troisieme_samedi','troisieme_dimanche',
              'quatrieme_lundi','quatrieme_mardi','quatrieme_mercredi','quatrieme_jeudi','quatrieme_vendredi','quatrieme_samedi','quatrieme_dimanche',
              'dernier_lundi','dernier_mardi','dernier_mercredi','dernier_jeudi','dernier_vendredi','dernier_samedi','dernier_dimanche'])->default('weekly');

              $table->time('time');
              $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
              $table->decimal('contribution_amount')->default(0);
              $table->boolean('is_active')->default(true);
              $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
