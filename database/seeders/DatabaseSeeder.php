<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

/**
 * Loads the real listings in the listings folder.
 * Safe to run again: a listing with the same reference is updated, not duplicated.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Artisan::call('listings:sync', outputBuffer: $this->command?->getOutput());

        foreach (require database_path('data/testimonials.php') as $order => $row) {
            Testimonial::updateOrCreate(['client_name' => $row['client_name']], $row + ['sort_order' => $order, 'is_published' => true]);
        }
    }
}
