<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\RecruitmentStep;
use App\Models\Service;
use App\Models\WhyUsItem;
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
        $steps = RecruitmentStep::active()->ordered()->get();
        return view('pages.steps', compact('steps'));
    }

    public function whyUs(): View
    {
        $whyUsItems = WhyUsItem::active()->ordered()->get();
        return view('pages.why-us', compact('whyUsItems'));
    }

    public function contact(): View
    {
        $countries = Country::active()->ordered()->get();
        $services = Service::active()->ordered()->get();
        return view('pages.contact', compact('countries', 'services'));
    }
}
