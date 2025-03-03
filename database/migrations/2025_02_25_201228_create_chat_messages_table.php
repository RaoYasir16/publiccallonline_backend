<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('chat_id')->constrained()->onDelete('cascade'); // Chat session ID
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade'); // Sender user ID
            $table->text('message')->nullable(); // Message content
            $table->boolean('is_read')->default(false); // Read status
            $table->enum('status', array_column(App\Enums\Chat\MessageEnum::cases(), 'value')); // Message status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
