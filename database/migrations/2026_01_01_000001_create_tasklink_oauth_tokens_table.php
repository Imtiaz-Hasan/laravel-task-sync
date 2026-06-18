<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasklink_oauth_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('provider')->index();
            $table->string('owner')->index();
            $table->text('access_token');
            $table->text('refresh_token')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'owner']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasklink_oauth_tokens');
    }
};
