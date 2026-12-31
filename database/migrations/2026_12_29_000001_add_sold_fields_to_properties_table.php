<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->date('sold_on')->nullable()->after('published_at'); // set = shown as Sold
            $table->unsignedBigInteger('list_price')->nullable()->after('price'); // asking price, shown under the sold price
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['sold_on', 'list_price']);
        });
    }
};
