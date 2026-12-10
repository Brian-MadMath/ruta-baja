<?php

use App\Database\PostgresExtensionEnabler;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql') {
            return;
        }

        $enabler = new PostgresExtensionEnabler;

        $enabler->enableRequiredExtensions(
            Schema::getConnection(),
            config('postgresql.extensions', []),
            (int) config('postgresql.target_major_version', 18),
        );
    }

    /**
     * Non-destructive rollback: extensions may pre-exist or be shared infrastructure.
     * Do not DROP EXTENSION (D26 / S0-T03 deployment rollback notes).
     */
    public function down(): void
    {
        //
    }
};
