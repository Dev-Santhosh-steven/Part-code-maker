<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('models', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id(); // UNSIGNED BIGINT AUTO_INCREMENT
            $table->string('model_no');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('models');
    }
};
