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
        Schema::table('candidates', function (Blueprint $table) {
            // Add the email column after the 'name' column and make it unique
            if (!Schema::hasColumn('candidates', 'email')) {
                $table->string('email')->after('name')->unique();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            // Drop the email column if it exists
            if (Schema::hasColumn('candidates', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};
