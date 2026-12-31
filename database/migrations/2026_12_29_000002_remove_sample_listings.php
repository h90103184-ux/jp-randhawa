<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** The site now has real listings, so the invented ones are deleted wherever it is deployed. */
    public function up(): void
    {
        $samples = DB::table('properties')->where('is_sample', true)->pluck('id');

        DB::table('property_images')->whereIn('property_id', $samples)->delete();
        DB::table('properties')->whereIn('id', $samples)->delete();
    }

    public function down(): void
    {
        //
    }
};
