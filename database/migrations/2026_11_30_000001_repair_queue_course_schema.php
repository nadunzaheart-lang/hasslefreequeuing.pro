<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('queues')) {
            Schema::table('queues', function (Blueprint $table) {
                if (!Schema::hasColumn('queues', 'window_number')) {
                    $table->string('window_number')->nullable();
                }
                if (!Schema::hasColumn('queues', 'transaction')) {
                    $table->string('transaction')->nullable();
                }
            });

            DB::table('queues')->whereNull('window_number')->update(['window_number' => '01']);
            DB::table('queues')->whereNull('transaction')->update(['transaction' => 'Registrar Service']);
        }

        if (Schema::hasTable('courses') && !Schema::hasColumn('courses', 'window_number')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->string('window_number')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Leave repaired columns to avoid breaking application data.
    }
};
