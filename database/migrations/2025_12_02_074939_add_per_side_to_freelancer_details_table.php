<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('freelancer_details', function (Blueprint $table) {
            $table->string('per_side')->nullable();
             $table->string('per_hour')->nullable(); 
            // existing_column_name ki jagah woh column likho jiske baad tum insert karna chahte ho
        });
    }
    
    public function down()
    {
        Schema::table('freelancer_details', function (Blueprint $table) {
            $table->dropColumn('per_side','per_hour');
        });
    }
};
