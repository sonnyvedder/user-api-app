<?php

use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;

function debugCode($r=array(),$f=TRUE){
	echo "<pre>";
	print_r($r);
	echo "</pre>";

	if($f==TRUE)
		die;
}


