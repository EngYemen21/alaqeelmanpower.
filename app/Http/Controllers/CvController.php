<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Cv;
use Illuminate\View\View;

class CvController extends Controller
{
    public function index(): View
    {
        $countries = Country::active()->ordered()->get();
        $cvs = Cv::with('country')
            ->active()
            ->whereIn('status', [Cv::STATUS_AVAILABLE, Cv::STATUS_RESERVED])
            ->ordered()
            ->get();

        return view('pages.cvs', compact('countries', 'cvs'));
    }
}
