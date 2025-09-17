<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use App\Models\Feature;
use App\Models\Slider;
use App\Models\Contact;
use App\Models\Page;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    private $slider;
    private $feature;
    private $counter;
    private $page;
    private $contact;
    private $testimonial;
    private $team;
    private $client;
    private $service;

    public function __construct(Slider $slider, Feature $feature , Counter $counter, Page $page , Contact $contact,
     Testimonial $testimonial, Team $team, Client $client , Service $service )
    {
        $this->page = $page;
        $this->slider = $slider;
        $this->feature = $feature;
        $this->counter = $counter;
        $this->contact = $contact;
        $this->testimonial = $testimonial;
        $this->team = $team;
        $this->client=$client;
        $this->service = $service;


    }

    public function index(){
        try{

            $sliders = $this->slider->active()->get();
            $features = $this->feature->active()->get();
            $counters = $this->counter->active()->get();
            $testimonials =$this->testimonial->active()->get();
            $teams = $this->team->active()->get();
            $clients=$this->client->active()->get();
            $services = $this->service->active()->get();
            $contacts = $this->contact->active()->get();
            $counter_page = $this->page->where('identifier', 'counter_page')->first();
            $about = $this->page->where('identifier', 'about')->first();
            $second_separator = $this->page->where('identifier', 'second_separator')->first();
            return view('front.index', compact('sliders','features','counters', 'counter_page', 'contacts', 'testimonials','teams', 'clients', 'about', 'second_separator', 'services'));


        }catch(\Exception $e){
            dd($e);
            return redirect()->back()->with(['error',__('message.something_wrong')]);
        }
    }



}
