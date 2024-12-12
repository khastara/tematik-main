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
        Schema::table('tema', function (Blueprint $table) {
            $table->text('add_info')->nullable()->after('description');
            $table->text('bg_banner')->nullable()->after('category_id');
            $table->text('image')->nullable()->after('category_id');
        });

        Schema::table('kontens', function (Blueprint $table) {
            $table->boolean('tema_description')->default(false)->after('tema_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
