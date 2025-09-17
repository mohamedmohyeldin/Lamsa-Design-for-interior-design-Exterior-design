<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactEmail;

class EmailController extends Controller
{
    public function SendWelcomeEmail()
    {
        $toEmail = 'fsd82021@gmail.com';
        $message = 'Your opinions, suggestions,
                    and ideas are vital to help
                    us improve and serve you
                    better in the future. Please
                    follow this link to provide
                    your feedback';


        $subject = 'Thanks for contacting us';

        $response = Mail::to($toEmail)->send(new ContactEmail($message, $subject));

        // dd($response);
    }
}
