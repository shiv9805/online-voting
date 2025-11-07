<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidate_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('candidate_requests', 'email')) {
                $table->string('email')->nullable()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('candidate_requests', function (Blueprint $table) {
            if (Schema::hasColumn('candidate_requests', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};
