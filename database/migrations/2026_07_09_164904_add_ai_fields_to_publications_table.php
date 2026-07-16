<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publications', function (Blueprint $table) {

            $table->float('ai_score')->nullable()->after('ai_status');

            $table->string('ai_reason')->nullable()->after('ai_score');

        });
    }

    public function down(): void
    {
        Schema::table('publications', function (Blueprint $table) {

            $table->dropColumn([
                'ai_score',
                'ai_reason'
            ]);

        });
    }
};
