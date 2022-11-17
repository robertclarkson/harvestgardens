<?php

use SilverStripe\Assets\Image;
use Bummzack\SortableFile\Forms\SortableUploadField;

class GalleryPage extends Page {

	private static $db = array(
	);

	private static $has_one = array(
		
	);

	private static $many_many = array(
		'Images' => Image::class
	);

	private static $many_many_extraFields = array(
        'Images' => array('SortOrder' => 'Int')
    );



	public function getCMSFields() {
		$fields = parent::getCMSFields();
		
		$imageField = new SortableUploadField('Images', 'Portfolio images');
		$fields->addFieldToTab('Root.Images', $imageField);
		
		return $fields;
	}

	public function getSettingsFields() {
		$fields = parent::getSettingsFields();
		// $fields->insertAfter(CheckboxField::create('ShowInFooter'), 'ShowInMenus');
		return $fields;
	}


	public function SortedImages(){
        return $this->Images()->Sort('SortOrder');
    }

}
class GalleryPage_Controller extends PageController {

}