<?php

namespace Modules\User\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Modules\Media\Entities\File;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class Welcome extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    private $firstName;
    public $heading;
    public $text;
 private $user;
    /**
     * Create a new instance.
     *
     * @param string $firstName
     * @return void
     */
    public function __construct($user)
    {
        $this->firstName = $user->first_name;
        $this->heading = trans('user::mail.welcome', ['name' => $user->first_name .' ' .$user->last_name]);
        $txxt = trans('user::mail.account_created') . ' ' . url('activateaccount/'.$user->active). ' ' .trans('user::mail.account_created_activaate') ;
        $this->text =$txxt;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject(trans('user::mail.welcome', ['name' => $this->firstName]))
            ->view("emails.{$this->getViewName()}", [
                'logo' => File::findOrNew(setting('storefront_mail_logo'))->path,
            ]);
    }

    private function getViewName()
    {
        return 'text' . (is_rtl() ? '_rtl' : '');
    }
}
