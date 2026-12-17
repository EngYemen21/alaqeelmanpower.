<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\HeroSlide;
use App\Models\Partner;
use App\Models\RecruitmentStep;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\WhyUsItem;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::active()->ordered()->get();
        $countries = Country::active()->ordered()->get();
        $offerCountries = Country::active()->where('is_summer_offer', true)->ordered()->get();
        $services = Service::active()->where('show_on_home', true)->ordered()->get();
        $allServices = Service::active()->ordered()->get();
        $steps = RecruitmentStep::active()->where('show_on_home', true)->ordered()->get();
        $whyUsItems = WhyUsItem::active()->where('show_on_home', true)->ordered()->get();
        $testimonials = Testimonial::active()->ordered()->get();
        $partners = Partner::active()->ordered()->get();
        $showOffers = SiteSetting::getValue('show_offers_section', '0') === '1';

        return view('pages.home', compact(
            'slides',
            'countries',
            'offerCountries',
            'services',
            'allServices',
            'steps',
            'whyUsItems',
            'testimonials',
            'partners',
            'showOffers'
        ));
    }
}
