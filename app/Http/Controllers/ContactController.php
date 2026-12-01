<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactEnquiryRequest;
use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function store(StoreContactEnquiryRequest $request): RedirectResponse
    {
        ContactEnquiry::create($request->validated());

        return back()->with('status', 'Thank you. Your message has been received and Anowara will respond as soon as possible.');
    }
}
