<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display contact page.
     */
    public function index(): View
    {
        return view('frontend.pages.contact', [
            'metaTitle' => 'Contact Us | Start Your Growth Journey | Rise O Solution',
            'metaDescription' => 'Get in touch with the Rise O Solution team. Request a discovery consultation for branding, web development, or SEO services.',
            'contactEmail' => Setting::get('contact_email', 'riseosolution@gmail.com'),
            'contactPhone' => Setting::get('contact_phone', '+91-97731 24586'),
            'contactAddress' => Setting::get('contact_address', 'Vadodara, Gujarat, India'),
            'contactMapLocation' => Setting::get('contact_map_location', Setting::get('contact_address', 'Vadodara, Gujarat, India')),
            'contactMapIframe' => Setting::get('contact_map_iframe', ''),
            'businessHours' => Setting::get('business_hours', 'Mon - Sat: 9:30 AM - 6:30 PM IST'),
        ]);
    }

    /**
     * Handle contact form submission and save to MySQL enquiries table.
     */
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'company' => ['nullable', 'string', 'max:120'],
            'service' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        Enquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_requested' => $validated['service'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', 'Thank you for reaching out! A RiseO growth strategist will contact you within 24 business hours.');
    }
}
