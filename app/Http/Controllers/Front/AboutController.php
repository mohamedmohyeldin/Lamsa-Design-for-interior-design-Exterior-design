<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Feature;
use App\Models\Contact;
use App\Models\page;
use App\Models\Team;
class AboutController extends Controller
{
    private $feature;
    private $contact;
    private $page;
    private $team;

    public function __construct( Feature $feature, Contact $contact , Page $page, Team $team)
    {
        $this->feature = $feature;
        $this->contact = $contact;
        $this->page = $page;
        $this->team = $team;
    }


    public function index(){
        try{
            $features = $this->feature->active()->get();
            $contacts = $this->contact->active()->get();
            $teams= $this->team->active()->get();
            $counter_page = $this->page->where('identifier', 'counter_page')->first();
            $about = $this->page->where('identifier', 'about')->first();
            $our_mission= $this->page->where('identifier', 'our_mission')->first();
            $our_vision = $this->page->where('identifier', 'our_vision')->first();

            return view('front.pages.about-us', compact('features', 'contacts', 'counter_page', 'teams','about', 'our_mission', 'our_vision'));
        }catch(\Exception $e){
            return redirect()->back()->with(['error',__('message.something_wrong')]);
        }
    }

}
