<?php

use SilverStripe\Security\Member;
use SilverStripe\ORM\DataObject;

class Vote extends DataObject {
	
	private static $db = [
		'Opinion' => 'Enum(array("I am in favour of the proposal","I am in favour of the proposal with the following conditions", "I am against the proposal unless the following conditions are also met","I am against the proposal for the following reason","I am neither in favour of nor against the proposal"))',
		'Reason' => 'Text'
	];

	private static $has_one = [
		'Voter' => Member::class,
		'Proposal' => 'Proposal'
	];

	private static $summary_fields = [
		'Voter.Name',
		'Opinion',
		'Reason'
	];
}