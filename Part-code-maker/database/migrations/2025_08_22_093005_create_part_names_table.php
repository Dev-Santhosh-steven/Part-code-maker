<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('part_names', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('part_name');

            
            $table->unsignedBigInteger('model_id');
            $table->foreign('model_id')->references('id')->on('models')->onDelete('cascade');

            $table->unsignedBigInteger('standard_part_id');
            $table->foreign('standard_part_id')->references('id')->on('standard_part_names')->onDelete('cascade');
            
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('part_names');
    }
};
