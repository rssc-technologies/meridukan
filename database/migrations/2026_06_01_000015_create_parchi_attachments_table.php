<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('parchi_attachments')) {
            return;
        }

        Schema::create('parchi_attachments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('parchi_request_id')->constrained('parchi_requests')->cascadeOnDelete();
            $table->enum('file_type', ['image', 'voice', 'document']);
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->longText('transcription_text')->nullable();
            $table->json('ai_response')->nullable();
            $table->timestamps();

            $table->index('parchi_request_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parchi_attachments');
    }
};
