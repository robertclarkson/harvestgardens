<?php 
use SheaDawson\TimePickerField\DatetimePickerField;
use SheaDawson\TimePickerField\TimePickerField;
use SilverStripe\Assets\Image;
use SilverStripe\Blog\Model\BlogPost;
use SilverStripe\Forms\DatetimeField;



class Event extends BlogPost {

	private static $db = array(
		'EventDate' => 'Datetime'
	);

	public function populateDefaults() 
	{
	    $this->EventDate = date('Y-m-d H:i:s');
	    parent::populateDefaults();
	}

	public function getCMSFields() {

    	$fields = parent::getCMSFields();
    	$fields->insertAfter($dtf = DatetimePickerField::create('EventDate'), 'Title');
  //   	$dtf->setField(
		//     'EventDate',
		//     TimePickerField::create('EventDate[time]')
		//         ->setTitle('Event date')
		//         ->addExtraClass('fieldgroup-field')
		// )->setRightTitle('Click on the boxes to pick dates and times');
    	// $dtf->setTimeField($tp = TimePickerField::create('EventDate[time]', ''));
    	// $dtf->setRightTitle('Click on the boxes to pick dates and times');
    	// $tp->addExtraClass('fieldgroup-field');
    	$fields->removeByName('Image');

    	return $fields;
    }


}