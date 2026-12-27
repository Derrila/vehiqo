<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addRole = ! Schema::hasColumn('users', 'role');
        $addStatus = ! Schema::hasColumn('users', 'status');

        if (! $addRole && ! $addStatus) {
            return;
        }

        Schema::table('users', function (Blueprint $table) use ($addRole, $addStatus): void {
            if ($addRole) {
                $table->string('role', 30)->default('garage')->index();
            }
            if ($addStatus) {
                $table->string('status', 30)->default('actif')->index();
            }
        });
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['role', 'status'],
            fn (string $column): bool => Schema::hasColumn('users', $column),
        ));

        if ($columns) {
            Schema::table('users', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }
};
