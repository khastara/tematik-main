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
        Schema::create('kontens', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->enum('type', ['article', 'image','video','jurnal','buku']);
            $table->text('description')->nullable();
            $table->longText('editorial')->nullable();
            $table->text('writer')->nullable();
            $table->text('image')->nullable();
            $table->text('video')->nullable();
            $table->text('file')->nullable();
            $table->foreignId('tema_id')
            ->constrained('tema')
            ->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('tema_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tema_id')
            ->constrained('tema')
            ->onDelete('cascade');
            $table->string('ip_address', 45);
            $table->timestamps();
        });

        Schema::table('tema', function (Blueprint $table) {
            $table->text('web_title')->nullable()->after('color_2');
            $table->unsignedInteger('views')->default(0)->after('color_2');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tema_views');
        Schema::dropIfExists('kontens');
    }
};
