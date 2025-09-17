<?php

namespace App\Http\Controllers\Front;

use App\Models\Counter;
use App\Models\Page;
use App\Models\Contact;
use App\Models\Service;
use App\Models\Client;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    private $counter;
    private $page;
    private $contact;
    private $service;
    private $client;
    public function __construct(Counter $counter, Page $page , Contact $contact, Service $service, Client $client)
    {

        $this->counter = $counter;
        $this->page = $page;
        $this->contact = $contact;
        $this->service = $service;
        $this->client= $client;
    }

    public function index()
    {
        try {
            $counters = $this->counter->active()->get();
            $counter_page = $this->page->where('identifier', 'counter_page')->first();
            $contacts = $this->contact->active()->get();
            $services = $this->service->active()->get();
            $clients = Client::all();
            return view('front.pages.services', compact('counters', 'counter_page', 'contacts','services', 'clients'));
        } catch (\Exception $e) {

            return redirect()->back()->with(['error', __('message.something_wrong')]);
        }
    }


    public function subservice($id){
        try {

            $contacts = $this->contact->active()->get();
            // $services = $this->service->active()->get();
            $service = $this->service->where('id', $id)->first();
            return view('front.pages.sub-services', compact('contacts', 'service'));
        } catch (\Exception $e) {
            // dd($e);
            return redirect()->back()->with(['error', __('message.something_wrong')]);
        }

    }

}
