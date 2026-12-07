<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Daftar tabel tenant yang membutuhkan kolom kecamatan_id.
     *
     * @var list<string>
     */
    private array $tenantTables = [
        'users',
        'settings',
        'letter_sequences',
        'posts',
        'categories',
        'announcements',
        'galleries',
        'popup_infographics',
        'officials',
        'institutions',
        'village_potentials',
        'public_facilities',
        'services',
        'service_requests',
        'complaints',
        'guest_books',
        'documents',
        'datasets',
        'publications',
        'statistic_categories',
        'statistic_indicators',
        'statistic_data',
        'visitor_logs',
        'audit_logs',
    ];

    /**
     * Unique constraint tunggal lama yang harus diubah menjadi komposit bersama kecamatan_id.
     *
     * @var array<string, string>
     */
    private array $compositeUniques = [
        'settings' => 'key',
        'letter_sequences' => 'year',
        'categories' => 'slug',
        'posts' => 'slug',
        'announcements' => 'slug',
        'services' => 'slug',
        'institutions' => 'slug',
        'village_potentials' => 'slug',
        'public_facilities' => 'slug',
        'documents' => 'slug',
        'datasets' => 'slug',
        'publications' => 'slug',
        'statistic_categories' => 'slug',
        'statistic_indicators' => 'slug',
    ];

    public function up(): void
    {
        foreach ($this->tenantTables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            if (! Schema::hasColumn($tableName, 'kecamatan_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('kecamatan_id')
                        ->nullable()
                        ->after('id')
                        ->constrained('kecamatans')
                        ->cascadeOnDelete();
                });
            }
        }

        foreach ($this->compositeUniques as $tableName => $column) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, $column)) {
                continue;
            }

            $oldIndex = "{$tableName}_{$column}_unique";

            Schema::table($tableName, function (Blueprint $table) use ($tableName, $column, $oldIndex) {
                if (Schema::hasIndex($tableName, $oldIndex)) {
                    $table->dropUnique($oldIndex);
                }

                $table->unique(['kecamatan_id', $column], "{$tableName}_kecamatan_{$column}_unique");
            });
        }
    }

    public function down(): void
    {
        foreach ($this->compositeUniques as $tableName => $column) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            $newIndex = "{$tableName}_kecamatan_{$column}_unique";

            Schema::table($tableName, function (Blueprint $table) use ($tableName, $column, $newIndex) {
                if (Schema::hasIndex($tableName, $newIndex)) {
                    $table->dropUnique($newIndex);
                }

                $table->unique($column);
            });
        }

        foreach (array_reverse($this->tenantTables) as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'kecamatan_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('kecamatan_id');
                });
            }
        }
    }
};
