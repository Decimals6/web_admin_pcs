<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'is_training')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_training')->default(false)->after('is_active');
            });

            // Migrasi data lama yang masih memakai role = 'training'
            DB::table('users')
                ->where('role', 'training')
                ->update(['is_training' => true]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'is_training')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_training');
            });
        }
    }
};
