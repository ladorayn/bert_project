<?php
namespace App\Mail;
 
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
 
class OrderNotification extends Mailable {
 
    use Queueable, SerializesModels;
		
	public $title 		= '';
	public $datas 	    = [];
	public $datasUpdate = [];
	
	public function __construct($title, $datas , $datasUpdate=[]) {
		$this->title        = $title;
		$this->datas        = $datas;
		$this->datasUpdate  = $datasUpdate;
	}
	
    //build the message.
    public function build() {

        $APP_ENV 	= env('APP_ENV');
        $titles 	= $this->title;

        if($APP_ENV == "development") $titles =  env('APP_ENV')." ".$this->title;

        $mail = $this->subject($titles)->view('emails.order')->with(['datas' => $this->datas, 'datasUpdate' => $this->datasUpdate]);
		
		return $mail;

		/*return $this->subject('Mail from me')
                    ->view('emails.test')->with(['datas' => $this->datas, 'datasUpdate' => $this->datasUpdate]);
		*/
	}
}