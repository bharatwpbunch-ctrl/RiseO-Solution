<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class LegalController extends Controller
{
    /**
     * Privacy Policy page.
     */
    public function privacy(): View
    {
        return view('frontend.pages.privacy', [
            'metaTitle' => 'Privacy Policy | Rise O Solution',
            'metaDescription' => 'Read our privacy policy and data governance practices at Rise O Solution.',
        ]);
    }

    /**
     * Terms & Conditions page.
     */
    public function terms(): View
    {
        return view('frontend.pages.terms', [
            'metaTitle' => 'Terms & Conditions | Rise O Solution',
            'metaDescription' => 'Review the terms and conditions for using Rise O Solution services and digital properties.',
        ]);
    }
}

