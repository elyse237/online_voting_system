<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->string('party')->nullable()->after('position');
            $table->text('biography')->nullable()->after('party');
            $table->string('photo')->nullable()->after('biography');
            $table->foreignId('election_id')->nullable()->constrained()->nullOnDelete()->after('photo');
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete()->after('election_id');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('position_id');
        });
    }

    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropForeign(['election_id', 'position_id', 'user_id']);
            $table->dropColumn(['party', 'biography', 'photo', 'election_id', 'position_id', 'user_id']);
        });
    }
};
