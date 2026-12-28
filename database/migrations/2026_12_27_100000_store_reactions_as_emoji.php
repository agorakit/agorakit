<?php

use App\Reaction;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Older installations still have this table in utf8, which can't hold an emoji
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `reactions` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }

        foreach (Reaction::LEGACY_NAMES as $name => $emoji) {
            DB::table('reactions')->where('type', $name)->update(['type' => $emoji]);
        }
    }

    /**
     * Reverse the migrations. The table stays in utf8mb4, for the emoji that never had a name.
     */
    public function down(): void
    {
        foreach (Reaction::LEGACY_NAMES as $name => $emoji) {
            DB::table('reactions')->whereRaw('BINARY `type` = ?', [$emoji])->update(['type' => $name]);
        }
    }
};
