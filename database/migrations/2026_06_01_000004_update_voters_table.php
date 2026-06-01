<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('voters', function (Blueprint $table) {
            $table->string('email')->nullable()->after('national_id');
            $table->string('phone')->nullable()->after('email');
            $table->string('photo')->nullable()->after('phone');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->after('photo');
            $table->foreignId('election_id')->nullable()->constrained()->nullOnDelete()->after('user_id');
            $table->boolean('has_voted')->default(false)->after('election_id');
        });
    }

    public function down(): void
    {
        Schema::table('voters', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone', 'photo', 'user_id', 'election_id', 'has_voted']);
        });
    }
};
