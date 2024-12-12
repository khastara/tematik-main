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
        Schema::create('tema', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->longText('description')->nullable();
            $table->text('address')->nullable();
            $table->string('path')->unique();
            $table->foreignId('category_id')
            ->nullable()
            ->constrained()
            ->onDelete('set null');
            $table->longText('pattern_1')->nullable();
            $table->longText('pattern_2')->nullable();
            $table->string('color_1',7);
            $table->string('color_2',7)->nullable();
            $table->text('email')->nullable();
            $table->text('twitter')->nullable();
            $table->text('ig')->nullable();
            $table->text('fb')->nullable();
            $table->text('youtube')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tema');
    }
};
