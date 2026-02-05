<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {

            // 1. Add columns first (nullable so migration won't fail)
            $table->unsignedBigInteger('sender_unit_id')->nullable()->after('document_type');
            $table->unsignedBigInteger('receiving_unit_id')->nullable()->after('sender_unit_id');
        });

        // 2. (Optional) Put default unit if units table has at least one row
        $defaultUnit = DB::table('units')->first();

        if ($defaultUnit) {
            DB::table('documents')->update([
                'sender_unit_id' => $defaultUnit->id,
                'receiving_unit_id' => $defaultUnit->id,
            ]);
        }

        Schema::table('documents', function (Blueprint $table) {

            // 3. Now add foreign keys
            $table->foreign('sender_unit_id')->references('id')->on('units')->cascadeOnDelete();
            $table->foreign('receiving_unit_id')->references('id')->on('units')->cascadeOnDelete();

            // 4. Remove old columns
            $table->dropColumn(['sender_unit', 'receiving_unit']);
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {

            $table->string('sender_unit')->nullable();
            $table->string('receiving_unit')->nullable();

            $table->dropForeign(['sender_unit_id']);
            $table->dropForeign(['receiving_unit_id']);

            $table->dropColumn(['sender_unit_id','receiving_unit_id']);
        });
    }
};
