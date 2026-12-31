<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->string('category', 80)->nullable()->after('type'); // shown instead of the type, e.g. "Restaurant business"
            $table->string('postal_code', 10)->nullable()->after('province');
            $table->string('notice')->nullable()->after('description'); // one line buyers must not miss
            $table->text('details')->nullable()->after('notice'); // extra rows for the details table, saved as JSON
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['category', 'postal_code', 'notice', 'details']);
        });
    }
};
