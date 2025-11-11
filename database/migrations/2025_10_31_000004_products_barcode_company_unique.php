<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // drop the existing unique index on barcode if exists, then add composite unique
            try {
                $table->dropUnique(['barcode']);
            } catch (\Throwable $e) {
                // index may not exist - ignore
            }

            $table->unique(['company_id', 'barcode']);
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            try {
                $table->dropUnique(['company_id', 'barcode']);
            } catch (\Throwable $e) {
            }

            $table->unique('barcode');
        });
    }
};
