<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Service;
use Illuminate\View\View;

class PageController extends Controller
{
    public function services(): View
    {
        $services = Service::active()->ordered()->get();
        return view('pages.services', compact('services'));
    }

    public function countries(): View
    {
        $countries = Country::active()->ordered()->get();
        return view('pages.countries', compact('countries'));
    }

    public function steps(): View
    {
        return view('pages.steps');
    }

    public function whyUs(): View
    {
        return view('pages.why-us');
    }

    public function contact(): View
    {
        $countries = Country::active()->ordered()->get();
        $services = Service::active()->ordered()->get();
        return view('pages.contact', compact('countries', 'services'));
    }
}
