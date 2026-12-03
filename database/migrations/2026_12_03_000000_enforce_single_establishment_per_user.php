<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasDuplicateOwners = DB::table('establecimientos')
            ->select('userId')
            ->groupBy('userId')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($hasDuplicateOwners) {
            throw new RuntimeException(
                'Cannot enforce one establishment per user because existing users own multiple establishments. Resolve those records before migrating.'
            );
        }

        Schema::table('establecimientos', function (Blueprint $table) {
            $table->unique('userId', 'establecimientos_user_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('establecimientos', function (Blueprint $table) {
            $table->dropUnique('establecimientos_user_id_unique');
        });
    }
};
