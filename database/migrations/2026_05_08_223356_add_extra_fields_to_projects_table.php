<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('project_status')->default('Venta activa')->after('description');
            $table->string('legal_status')->default('Habilitado')->after('project_status');
            $table->date('delivery_date')->nullable()->after('legal_status');
            $table->integer('total_units')->default(0)->after('delivery_date');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['project_status', 'legal_status', 'delivery_date', 'total_units']);
        });
    }
};
