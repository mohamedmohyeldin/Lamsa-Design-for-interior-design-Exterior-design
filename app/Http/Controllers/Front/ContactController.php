<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\ContactRequest;
use App\Models\Contact;
use App\Models\ContactUs;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{

    private $contact;
    private $page;
    private $contactUs;



    public function __construct(Contact $contact, Page $page, ContactUs $contactUs)
    {

        $this->contact = $contact;
        $this->page = $page;
        $this->contactUs = $contactUs;
    }




    public function index()
    {
        try {
            $contacts = $this->contact->active()->get();
            $counter_page = $this->page->where('identifier', 'counter_page')->first();
            $contact_us = $this->page->where('identifier', 'contact_us')->first();
            $contactUs = $this->contactUs->active()->get();

            return view('front.pages.contact-us', compact('contacts', 'counter_page', 'contact_us', 'contactUs'));
        } catch (\Exception $e) {
            return redirect()->back()->with(['error', __('message.something_wrong')]);
        }
    }

    public function contact_post(ContactRequest $request)
    {
        try {
            $request_data = $request->except('_token');
            // dd($request_data);
            $contact_us = $this->contactUs->create($request_data);
            Mail::to(settings()->contact_email)->send(new \App\Mail\ContactEmail($contact_us)); // mail to admin
            Mail::to($request->input('email'))->send(new \App\Mail\ContactMail($contact_us)); //mail to user
            return redirect()->back()->with(['success' => __('message.created.successfully')]);
        } catch (\Exception $e) {
            // dd($e);
            return redirect()->back()->with(['error' => __('message.something_wrong')]);

        }
    }
}
