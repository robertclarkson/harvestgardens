<?php 


class Event extends BlogPost {

	private static $db = array(
		'EventDate' => 'SS_DateTime'
	);

	private static $defaults = array(
		'EventDate' => 'NOW'
	);

	public function getCMSFields() {

    	$fields = parent::getCMSFields();
    	$fields->insertAfter($dtf = DateTimeField::create('EventDate'), 'Title');
    	$dtf->getDateField()->setConfig('showcalendar', 1);
    	$dtf->setTimeField($tp = TimePickerField::create('EventDate[time]', ''));
    	$dtf->setRightTitle('Click on the boxes to pick dates and times');
    	$tp->addExtraClass('fieldgroup-field');
    	$fields->removeByName('Image');

    	return $fields;
    }


}