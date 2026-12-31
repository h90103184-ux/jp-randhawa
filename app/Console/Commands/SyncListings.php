<?php

namespace App\Console\Commands;

use App\Listings\ListingFile;
use App\Models\Feature;
use App\Models\Property;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class SyncListings extends Command
{
    protected $signature = 'listings:sync {--path= : Read listings from another folder}';

    protected $description = 'Put every listing in the listings folder on the website';

    public function handle(): int
    {
        $failed = false;
        $seen = [];

        foreach (File::directories($this->option('path') ?: base_path('listings')) as $directory) {
            $folder = basename($directory);
            if (str_starts_with($folder, '_')) {
                continue;
            }

            if (! is_file($directory.'/listing.txt')) {
                $this->error("{$folder}: there is no listing.txt in this folder.");
                $failed = true;

                continue;
            }

            $listing = new ListingFile(File::get($directory.'/listing.txt'));
            $reference = $listing->values['reference'];
            if ($reference !== null && isset($seen[$reference])) {
                $listing->errors[] = "Listing number {$reference} is already used by the folder {$seen[$reference]}.";
            }

            if ($listing->errors) {
                $this->error("{$folder}: not added. Fix this in listing.txt and run the command again:");
                foreach ($listing->errors as $error) {
                    $this->line('  - '.$error);
                }
                $failed = true;

                continue;
            }

            $seen[$reference] = $folder;
            $photos = $this->copyPhotos($directory, Str::slug($folder));
            $property = $this->save($listing, $photos);

            $this->info("{$folder}: ".($property->published_at ? 'on the site' : 'saved but hidden').', '.count($photos).' '.Str::plural('photo', count($photos)).'.');
            if ($property->published_at) {
                $this->line('  '.route('properties.show', $property));
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    /** @param list<string> $photos */
    private function save(ListingFile $listing, array $photos): Property
    {
        return DB::transaction(function () use ($listing, $photos) {
            $property = Property::firstOrNew(['reference' => $listing->values['reference']]);
            $property->fill($listing->values);
            $property->slug = Str::slug($property->title.'-'.$property->reference);
            $property->save();

            $property->images()->delete();
            foreach ($photos as $i => $path) {
                $property->images()->create(['path' => $path, 'alt' => $property->title.', photo '.($i + 1), 'sort_order' => $i]);
            }

            $property->features()->sync(collect($listing->features)->map(
                fn (string $name) => Feature::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id
            )->unique());

            return $property;
        });
    }

    /**
     * Copy the photos to the public folder as 01.jpg, 02.jpg… in file-name order.
     *
     * @return list<string> paths relative to public/images/properties
     */
    private function copyPhotos(string $directory, string $folder): array
    {
        $files = collect(File::files($directory))->reject(fn ($file) => $file->getFilename() === 'listing.txt' || str_starts_with($file->getFilename(), '.'))
            ->sortBy(fn ($file) => $file->getFilename(), SORT_NATURAL | SORT_FLAG_CASE)->values();

        [$photos, $others] = $files->partition(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true));

        // A photo named "placeholder" is used only while there are no others.
        $real = $photos->reject(fn ($file) => str_starts_with(strtolower($file->getFilename()), 'placeholder.'));
        $photos = $real->isNotEmpty() ? $real : $photos;

        foreach ($others as $file) {
            $this->warn("  {$file->getFilename()} was skipped. Photos must be jpg, png or webp.");
        }

        File::ensureDirectoryExists(public_path("images/properties/{$folder}"));

        return $photos->values()->map(function ($file, int $i) use ($folder) {
            if ($file->getSize() > 2_000_000) {
                $this->warn("  {$file->getFilename()} is larger than 2 MB and will slow the page. Resize it to about 1600 pixels wide.");
            }
            $path = sprintf('%s/%02d.%s', $folder, $i + 1, strtolower($file->getExtension()));
            File::copy($file->getPathname(), public_path('images/properties/'.$path));

            return $path;
        })->all();
    }
}
