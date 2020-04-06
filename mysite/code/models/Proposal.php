<?php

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

}