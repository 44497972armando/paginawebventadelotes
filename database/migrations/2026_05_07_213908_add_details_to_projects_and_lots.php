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
        Schema::table('projects', function (Blueprint $table) {
            $table->text('description')->after('location')->nullable();
        });

        Schema::table('lots', function (Blueprint $table) {
            $table->decimal('area', 10, 2)->after('name')->nullable();
            $table->decimal('price', 15, 2)->after('area')->nullable();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('lots', function (Blueprint $table) {
            $table->dropColumn(['area', 'price']);
        });
    }

};
