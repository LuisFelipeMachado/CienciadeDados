<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->integer('age');
            $table->integer('sex');
            $table->integer('cp');
            $table->integer('trestbps');
            $table->integer('chol');
            $table->integer('fbs');
            $table->integer('restecg');
            $table->integer('thalach');
            $table->integer('exang');
            $table->float('oldpeak');
            $table->integer('slope');
            $table->integer('ca');
            $table->integer('thal');
            $table->integer('target');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
