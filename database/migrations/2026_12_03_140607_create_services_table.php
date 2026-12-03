<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'foto_video' atau 'desain'
            $table->string('title');
            $table->string('price')->nullable();
            $table->text('description')->nullable();
            $table->string('status')->default('Active'); // 'Active' atau 'Archived'
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};