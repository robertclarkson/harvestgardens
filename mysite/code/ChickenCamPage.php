<?php

use SilverStripe\Forms\TextField;

class ChickenCamPage extends Page {

	private static $db = array(
		'ChickenCamImage' => 'Varchar(255)'
	);

	private static $has_one = array(
		
	);

	private static $many_many = array(

	);

	private static $many_many_extraFields = array(
        
    );

	public function getPictureTime() {
		$fetch = new RestfulService(
	        'http://chickens.robertclarkson.net/camera/current.jpg'
	    );
	    $conn = $fetch->request();
	    $headers = $conn->getHeaders();
	    $lastmodGMT = $headers['Last-Modified'];
	    $date = date('D dS M Y H:i a', strtotime($lastmodGMT));

	    return $date;
	}

	public function getCMSFields() {
		$fields = parent::getCMSFields();
		$fields->insertbefore(TextField::create('ChickenCamImage'), 'Content');
		
		return $fields;
	}

	public function getSettingsFields() {
		$fields = parent::getSettingsFields();
		return $fields;
	}

}
class ChickenCamPage_Controller extends PageController {

}