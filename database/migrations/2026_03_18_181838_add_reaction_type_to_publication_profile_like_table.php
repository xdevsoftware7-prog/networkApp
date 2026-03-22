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
        Schema::table('publication_profile_like', function (Blueprint $table) {
            $table->string('reaction_type')->default('heart')->after('publication_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publication_profile_like', function (Blueprint $table) {
            $table->dropColumn('reaction_type');
        });
    }
};
