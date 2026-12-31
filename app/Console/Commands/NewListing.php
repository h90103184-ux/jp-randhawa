<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class NewListing extends Command
{
    protected $signature = 'listings:new {name : A short name, for example "220 Yonge St Toronto"}';

    protected $description = 'Make a folder with a blank listing.txt to fill in';

    public function handle(): int
    {
        $folder = Str::slug($this->argument('name'));
        $path = base_path('listings/'.$folder);

        if ($folder === '' || File::exists($path)) {
            $this->error($folder === '' ? 'Give the listing a name with letters or numbers.' : "listings/{$folder} already exists. Choose another name.");

            return self::FAILURE;
        }

        File::makeDirectory($path);
        File::copy(base_path('listings/_template/listing.txt'), $path.'/listing.txt');

        $this->info("Made listings/{$folder}");
        $this->line('  1. Fill in listing.txt');
        $this->line('  2. Put the photos in the same folder, named 01.jpg, 02.jpg and so on');
        $this->line('  3. Run: php artisan listings:sync');

        return self::SUCCESS;
    }
}
