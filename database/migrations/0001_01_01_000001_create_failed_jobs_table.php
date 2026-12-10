<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->string('connection');
            $table->string('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('failed_jobs') && DB::table('failed_jobs')->exists()) {
            throw new RuntimeException(
                'Refusing to drop failed_jobs while rows remain. Quiesce writers and archive or prune records through an authorized operational procedure before rollback.'
            );
        }

        Schema::dropIfExists('failed_jobs');
    }
};
