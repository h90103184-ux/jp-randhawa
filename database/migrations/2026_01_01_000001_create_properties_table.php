<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('type', 30)->index();     // see App\Enums\PropertyType
            $table->string('status', 10)->index();   // see App\Enums\ListingStatus
            $table->unsignedBigInteger('price')->index(); // whole Canadian dollars; per month for rentals
            $table->text('description');
            $table->string('address')->nullable();
            $table->string('city', 80)->index();
            $table->string('province', 2)->default('ON');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->unsignedTinyInteger('bedrooms')->nullable();
            $table->decimal('bathrooms', 3, 1)->nullable();
            $table->unsignedTinyInteger('garages')->nullable();
            $table->unsignedInteger('area_sqft')->nullable();
            $table->unsignedSmallInteger('year_built')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_sample')->default(false);
            $table->timestamp('published_at')->nullable()->index(); // empty = hidden from the site
            $table->timestamps();
        });

        Schema::create('property_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->string('path'); // relative to public/images/properties
            $table->string('alt')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->string('slug', 80)->unique();
            $table->timestamps();
        });

        Schema::create('feature_property', function (Blueprint $table) {
            $table->foreignId('feature_id')->constrained()->cascadeOnDelete();
            $table->foreignId('property_id')->constrained()->cascadeOnDelete();
            $table->primary(['feature_id', 'property_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_property');
        Schema::dropIfExists('features');
        Schema::dropIfExists('property_images');
        Schema::dropIfExists('properties');
    }
};
