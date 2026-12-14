<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;

class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        Enquiry::create($request->validated());

        return redirect()
            ->to(route('contact').'#enquiry')
            ->with('enquiry_sent', 'Thank you. Your enquiry has been received and the department will respond by email.');
    }
}
