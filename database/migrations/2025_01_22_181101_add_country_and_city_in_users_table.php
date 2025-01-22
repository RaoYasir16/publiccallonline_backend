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
            $table->foreignId('country_id')->nullable()->after('email')->constrained('countries');
            $table->foreignId('city_id')->nullable()->after('country_id')->constrained('cities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign('users_country_id_foreign');
            $table->dropForeign('users_city_id_foreign');
            $table->dropColumn('country_id');
            $table->dropColumn('city_id');
        });
    }
};
