<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['city', 'building', 'landmark', 'hideout', 'region'])
                ->default('landmark');
            $table->text('historical_context')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }
};
