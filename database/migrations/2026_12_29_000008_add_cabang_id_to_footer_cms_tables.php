<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $tables = ['footer_texts', 'footer_links', 'footer_text_segments', 'footer_custom_texts'];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'cabang_id')) continue;
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('cabang_id')->nullable()
                    ->constrained('cabang_smb')->cascadeOnUpdate()->restrictOnDelete();
                $table->index('cabang_id');
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tables) as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'cabang_id')) continue;
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign(['cabang_id']);
                $table->dropIndex(['cabang_id']);
                $table->dropColumn('cabang_id');
            });
        }
    }
};
