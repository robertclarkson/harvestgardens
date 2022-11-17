<?php

use SilverStripe\Assets\Image;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\EmailField;
use SilverStripe\Forms\TextField;
use SilverStripe\Forms\HTMLEditor\HTMLEditorField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\ORM\DataExtension;

class SiteConfigExtension extends DataExtension {


	private static $db = array(
	    // "last" => "Decimal(16,8)",
	    // "date" => "Datetime",
	    // "SiteWarning" => "HTMLText",
	    "AdminEmail" => 'Varchar(127)',
	    "Phone" => 'Varchar(127)',

	    'GoogleAnalytics' => 'HTMLText',
	    
	    "Facebook" => 'Varchar(127)',
	    // "Twitter" => 'Varchar(127)',
	    // "Youtube" => 'Varchar(127)',
	    "FooterContact" => "HTMLText",

	);

	public static $has_one = array(
        'Logo' => Image::class
    );

	public function updateCMSFields(FieldList $fields) {
		// $fields->addFieldToTab('Root.Main', new TextField('last'));
		$fields->addFieldToTab('Root.Main', new EmailField('AdminEmail'));
		$fields->addFieldToTab('Root.Main', new TextField('Phone'));

		// $fields->addFieldToTab('Root.Main', new DateTimeField('date'));
		$fields->addFieldToTab('Root.Main', new HTMLEditorField('FooterContact'));
		$fields->addFieldToTab('Root.Main', new TextareaField('GoogleAnalytics'));

		$fields->addFieldToTab('Root.Main', new TextField('Facebook'));
		$fields->addFieldToTab('Root.Main', new UploadField('Logo'));
		// $fields->addFieldToTab('Root.Main', new TextField('Twitter'));
		// $fields->addFieldToTab('Root.Main', new TextField('Youtube'));


		
	}


}