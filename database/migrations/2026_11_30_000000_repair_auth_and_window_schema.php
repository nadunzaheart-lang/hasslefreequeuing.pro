<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add the staff-window assignment column if an older database is missing it.
        if (!Schema::hasColumn('users', 'window_number')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('window_number')->nullable()->after('password');
            });
        }

        if (!Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false)->after('window_number');
            });
        }

        // Older staff users should default to Window 01.
        DB::table('users')
            ->where('is_admin', false)
            ->whereNull('window_number')
            ->update(['window_number' => '01']);

        // Repair an older windows table without replacing existing window data.
        if (Schema::hasTable('windows')) {
            Schema::table('windows', function (Blueprint $table) {
                if (!Schema::hasColumn('windows', 'window_number')) {
                    $table->string('window_number')->nullable();
                }
                if (!Schema::hasColumn('windows', 'name')) {
                    $table->string('name')->nullable();
                }
                if (!Schema::hasColumn('windows', 'letter_prefix')) {
                    $table->string('letter_prefix', 1)->nullable();
                }
            });

            $hasPrefix = Schema::hasColumn('windows', 'prefix');
            $windows = DB::table('windows')->get();

            foreach ($windows as $index => $window) {
                $number = $window->window_number ?? str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                $prefix = $hasPrefix
                    ? ($window->prefix ?: chr(65 + $index))
                    : ($window->letter_prefix ?: chr(65 + $index));

                DB::table('windows')->where('id', $window->id)->update([
                    'window_number' => $number,
                    'name' => $window->name ?: ('Registrar ' . (int) $number),
                    'letter_prefix' => strtoupper(substr((string) $prefix, 0, 1)),
                ]);
            }

            // Seed the standard windows only when the table is completely empty.
            if (DB::table('windows')->count() === 0) {
                $now = now();
                foreach (['A', 'B', 'C', 'D', 'E'] as $index => $letter) {
                    DB::table('windows')->insert([
                        'window_number' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                        'name' => 'Registrar ' . ($index + 1),
                        'letter_prefix' => $letter,
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        // Older database versions used window_id/course_id instead of window_number.
        if (Schema::hasTable('queues')) {
            Schema::table('queues', function (Blueprint $table) {
                if (!Schema::hasColumn('queues', 'window_number')) {
                    $table->string('window_number')->nullable()->after('status');
                }
                if (!Schema::hasColumn('queues', 'transaction')) {
                    $table->string('transaction')->nullable()->after('student_id');
                }
            });

            DB::table('queues')->whereNull('window_number')->update(['window_number' => '01']);
            DB::table('queues')->whereNull('transaction')->update(['transaction' => 'Registrar Service']);
        }

        if (Schema::hasTable('courses')) {
            Schema::table('courses', function (Blueprint $table) {
                if (!Schema::hasColumn('courses', 'window_number')) {
                    $table->string('window_number')->nullable()->after('course_name');
                }
            });
        }
    }

    public function down(): void
    {
        // This repair migration deliberately leaves repaired columns in place.
    }
};
