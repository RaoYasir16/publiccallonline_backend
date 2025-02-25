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
        Schema::create('user_addresses', function (Blueprint $table): void {
            $table->id();
            $table->enum('address_type', array_column(App\Enums\User\AddressTypeEnum::cases(), 'value'));
            $table->bigInteger('user_id')->nullable();
            $table->string('contact_person_name', 100)->nullable();
            $table->string('contact_person_number', 20);
            $table->string('address', 250)->nullable();
            $table->string('road', 50)->nullable();
            $table->string('house', 50)->nullable();
            $table->string('floor', 10)->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->tinyInteger('is_default')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_addresses');
    }
};
