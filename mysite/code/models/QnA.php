<?php

use SilverStripe\Security\Member;
use SilverStripe\ORM\DataObject;

class QnA extends DataObject {
	
	private static $db = [
		'Question' => 'Varchar(255)',
		'Answer' => 'Text'
	];

	private static $has_one = [
		'Proposal' => 'Proposal',
		'Questioner' => Member::class
	];
	
	private static $summary_fields = [
		'Question',
		'Answer'
	];
}