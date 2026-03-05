<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->text('role_encrypted'); // hasil Crypt::encryptString()
            $table->timestamp('assigned_at')->nullable();
            $table->timestamps();

            $table->unique('player_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_roles');
    }
};
