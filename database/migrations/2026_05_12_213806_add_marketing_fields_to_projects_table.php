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
            $table->string('subtitle_suffix')->nullable();
            $table->string('badge_top')->nullable();
            $table->string('interested_count_text')->nullable();
            $table->string('discount_label')->nullable();
            $table->string('stock_label')->nullable();
            $table->string('benefit_1')->nullable();
            $table->string('benefit_2')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle_suffix', 'badge_top', 'interested_count_text', 
                'discount_label', 'stock_label', 'benefit_1', 'benefit_2'
            ]);
        });
    }
};
