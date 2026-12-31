<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'latest' => Property::published()->with('images')->newest()->take(6)->get(),
            'counts' => Property::published()->toBase()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
            'testimonials' => Testimonial::where('is_published', true)->orderBy('sort_order')->get(),
        ]);
    }
}
