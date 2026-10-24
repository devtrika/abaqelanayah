<?php

namespace App\Http\Controllers\Website;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\ContactRequest;

class ContactController {

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create() {
        return view('website.contact.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(ContactRequest $request) {
        $msg = trans('contact::attributes.' . $request['type']) . '<br>' . $request['phone'] . '<br>' . $request['email'] . '<br>' . $request['message'];
        Mail::send([], [], function (Message $message) use ($request, $msg) {
            $message->subject($request->subject)
                    ->replyTo($request->email)
                    ->to(setting('store_email'))
                    ->setBody($msg, 'text/html');
            ;
        });

        return back()->with('success', trans('contact::messages.your_message_has_been_sent'));
    }

}
