<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_part_names', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->unsignedBigInteger('model_id');
            $table->unsignedBigInteger('part_name_id');
            $table->string('standard_part_name');
            $table->timestamps();

            $table->foreign('model_id')
                  ->references('id')->on('models')
                  ->onDelete('cascade');

          
            $table->foreign('part_name_id')
                  ->references('id')->on('part_names')
                  ->onDelete('cascade'); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_part_names');
    }



};
