<?php
namespace App\Mail;
 
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
 
class ContactUsNotification extends Mailable {
 
    use Queueable, SerializesModels;
		
	public $title     = '';
	public $content     = '';
	public $user        = [];
	
	public function __construct($user=[], $title , $content) {
		$this->title      = $title;
		$this->content      = $content;
		$this->user         = $user;
	}
	 
    public function build() {

        $APP_ENV 	= env('APP_ENV');
        $titles 	= $this->title;

        if($APP_ENV == "development") $titles =  env('APP_ENV')." ".$this->title;

        $mail = $this->subject($titles)->view('emails.contact-us')->with(['content' => $this->content,'user' => $this->user,'subject' => $titles]);
		 
		
		return $mail;
    }
}