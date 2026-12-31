<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('location_line')->nullable()->after('postal_code'); // shown under the title instead of the address
            $table->string('cover_position', 30)->nullable()->after('details'); // which part of the first photo to keep when cropped, e.g. "80% 50%"
            $table->text('source_note')->nullable()->after('cover_position');   // small print required by the listing source
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['location_line', 'cover_position', 'source_note']);
        });
    }
};
