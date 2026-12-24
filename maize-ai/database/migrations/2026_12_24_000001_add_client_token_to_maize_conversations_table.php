<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('maize_conversations', function (Blueprint $table) {
            $table->string('client_token', 64)->nullable()->after('uuid')->index();
        });
    }

    public function down(): void
    {
        Schema::table('maize_conversations', function (Blueprint $table) {
            $table->dropIndex(['client_token']);
            $table->dropColumn('client_token');
        });
    }
};
