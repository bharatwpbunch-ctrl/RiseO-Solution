<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    /**
     * Display a listing of enquiries / leads.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = Enquiry::query()->latest('id');

        if ($status && in_array($status, ['new', 'contacted', 'qualified', 'closed'])) {
            $query->where('status', $status);
        }

        $enquiries = $query->paginate(20)->withQueryString();

        $counts = [
            'total' => Enquiry::count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'contacted' => Enquiry::where('status', 'contacted')->count(),
            'qualified' => Enquiry::where('status', 'qualified')->count(),
            'closed' => Enquiry::where('status', 'closed')->count(),
        ];

        return view('admin.enquiries.index', compact('enquiries', 'counts'));
    }

    /**
     * Display specific enquiry details.
     */
    public function show(Enquiry $enquiry): View
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    /**
     * Update enquiry status or notes.
     */
    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,qualified,closed'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $enquiry->update($validated);

        return redirect()->route('admin.enquiries.show', $enquiry)->with('success', 'Enquiry status and notes updated.');
    }

    /**
     * Remove the specified enquiry.
     */
    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted successfully.');
    }
}
