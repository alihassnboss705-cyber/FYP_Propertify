<?php

namespace App\Http\Controllers;
use mail;
use App\Mail\ScheduleMail;
use Illuminate\Http\Request;

class MailController extends Controller
{
    public function index()
    {
        $mailData =[
        'title'=> 'mail from propertybailiffs',
        'body'=> 'testing',
        ];
        Mail::to('zainrock41@gmail.com')->send(new ScheduleMail($mailData));
    }
}
