<?php

use SilverStripe\Security\Member;
use SilverStripe\ORM\DataObject;

class Proposal extends DataObject {
	
	private static $db = [
		'Title' => 'Varchar(255)',
		'Description' => 'Text',
		'Decision' => 'Text'
	];

	private static $has_one = [
		'Owner' => Member::class
	];

	private static $has_many = [
		'QnAs' => 'QnA',
		'Votes' => 'Vote'
	];

	public function ForVotes() {
		return $this->Votes()->filter([
			'Opinion' => ['I am in favour of the proposal', 'I am in favour of the proposal with the following conditions']
		])->count();
	}

	public function AgainstVotes() {
		return $this->Votes()->filter([
			'Opinion' => ['I am against the proposal unless the following conditions are also met', 'I am against the proposal for the following reason']
		])->count();
	}

}