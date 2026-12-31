<?php

use App\Models\Property;
use Illuminate\Support\Facades\Artisan;

Artisan::command('listings:clear-samples', function () {
    $this->info(Property::where('is_sample', true)->delete().' sample listings removed.');
})->purpose('Remove the sample listings before the site goes live');
