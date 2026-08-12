<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories',function(Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('color')->default('#a8e600');
            $table->timestamps();
        });

        // inserer directement dans la base de donnee

        DB::table('categories')->insert([
            ['name'=>'personnel' , 'color'=>'#a8e600' , 'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'travail' , 'color'=>'#e85d04' , 'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'etude' , 'color'=>'#f4a261' , 'created_at'=>now(),'updated_at'=>now()],
            ['name'=>'sante' , 'color'=>'#2a9d8f' , 'created_at'=>now(),'updated_at'=>now()],
            
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
