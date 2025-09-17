<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\page;
use App\Models\Testimonial;
use App\Models\Project;

class GalleryController extends Controller
{

    private $contact;
    private $page;
    private $testimonial;
    private $project;

    public function __construct(Contact $contact, Page $page, Testimonial $testimonial, Project $project)
    {

        $this->contact = $contact;
        $this->page = $page;
        $this->testimonial = $testimonial;

        $this->project= $project;
    }

    public function index()
    {
        try {
            $contacts = $this->contact->active()->get();
            $counter_page = $this->page->where('identifier', 'counter_page')->first();
            $testimonials = $this->testimonial->active()->get();
            $projects = $this->project->active()->latest('id')->paginate(6);

            return view('front.pages.gallery', compact( 'contacts', 'counter_page', 'testimonials', 'projects'));
        } catch (\Exception $e) {
            return redirect()->back()->with(['error', __('message.something_wrong')]);
        }
    }

    public function single_project($id){
        try{
            $project = $this->project->where('id', $id)->first();
            $contacts = $this->contact->active()->get();
            return view('front.pages.project', compact('project', 'contacts'));
        } catch(\Exception $e){
            // dd($e);
            return redirect()->back()->with('error',__('message.something_wrong'));
        }
    }
}
