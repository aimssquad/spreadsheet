<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change enum to string to support more field types
        DB::statement("ALTER TABLE form_fields MODIFY COLUMN type VARCHAR(50) NOT NULL DEFAULT 'text'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to enum (limited types)
        DB::statement("ALTER TABLE form_fields MODIFY COLUMN type ENUM('text', 'number', 'email', 'date', 'dropdown', 'checkbox', 'textarea') NOT NULL DEFAULT 'text'");
    }
};
