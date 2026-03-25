<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('frontend.contact.index');
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        try {
            Mail::to(config('mail.from.address'))->send(new ContactFormMail(
                $request->validated('name'),
                $request->validated('email'),
                $request->validated('subject') ?? '',
                $request->validated('message'),
            ));
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('contact')->with('error', 'We could not send your message. Please try again or email us directly.');
        }

        return redirect()->route('contact')->with('success', 'Thank you! We have received your message and will get back to you soon.');
    }
}
