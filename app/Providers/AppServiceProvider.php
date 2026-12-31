<?php

namespace App\Providers;

use App\Models\Property;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Paginator::defaultView('partials.pagination');

        RateLimiter::for('inquiries', fn (Request $request) => Limit::perHour(6)->by($request->ip())->response(
            fn () => redirect()->to(strtok(url()->previous(), '#').'#contact-form')->withInput($request->except('website', 'started'))
                ->withErrors(['limit' => 'You have sent several messages in the last hour. Please call JP at '.config('agent.phone').' instead.'])
        ));

        // City list for the search bar, taken from the live listings.
        View::composer(['components.search-bar', 'properties.index'], fn ($view) => $view->with(
            'cities', Property::published()->distinct()->orderBy('city')->pluck('city')
        ));
    }
}
