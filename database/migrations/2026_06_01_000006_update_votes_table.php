<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->foreignId('election_id')->nullable()->constrained()->nullOnDelete()->after('candidate_id');
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete()->after('election_id');
            $table->string('ip_address', 45)->nullable()->after('position_id');
            $table->text('user_agent')->nullable()->after('ip_address');
        });
    }

    public function down(): void
    {
        Schema::table('votes', function (Blueprint $table) {
            $table->dropForeign(['election_id', 'position_id']);
            $table->dropColumn(['election_id', 'position_id', 'ip_address', 'user_agent']);
        });
    }
};
