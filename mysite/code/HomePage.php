<?php

use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextareaField;

class HomePage extends Page {

	private static $db = array(
		'FacebookWidget' => 'HTMLText',
		'Overlay' => 'HTMLText',
	);

	private static $has_one = array(
		
	);

	private static $many_many = array(
		
	);

	private static $many_many_extraFields = array(
        
    );



	public function getCMSFields() {
		$fields = parent::getCMSFields();
		
		$fields->addFieldToTab('Root.Main', HTMLEditorField::create('Overlay'));
		$fields->addFieldToTab('Root.Main', TextareaField::create('FacebookWidget'));
		return $fields;
	}

	public function getSettingsFields() {
		$fields = parent::getSettingsFields();
		
		return $fields;
	}


}
class HomePage_Controller extends PageController {

	public function ChickenCamPage() {
		return ChickenCamPage::get()->first();
	}

}