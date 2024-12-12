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
        Schema::create('tema_organization', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')
            ->constrained()
            ->onDelete('cascade');
            $table->foreignId('tema_id')
            ->constrained('tema')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tema_user');
        Schema::dropIfExists('tema_organization');
    }
};
