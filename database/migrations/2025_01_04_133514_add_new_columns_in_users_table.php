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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone')->after('email')->unique()->nullable();
            $table->enum('user_type', array_column(App\Enums\User\UserTypeEnum::cases(), 'value'))->after('password');
            $table->enum('status', array_column(App\Enums\User\UserStatus::cases(), 'value'))->after('user_type');
            $table->string('profile_picture')->after('user_type')->default('default-image.png');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['user_type', 'user_type', 'deleted_at', 'status', 'profile_picture']);
        });
    }
};
