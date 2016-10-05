<?php

class SiteConfigExtension extends DataExtension {


	private static $db = array(
	    // "last" => "Decimal(16,8)",
	    // "date" => "SS_DateTime",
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
        'Logo' => 'Image'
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