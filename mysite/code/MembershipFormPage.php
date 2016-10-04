<?php
class MembershipFormPage extends UserDefinedForm {

	private static $db = array(
		'NotLoggedInContent' => 'HTMLText'
	);

	private static $has_one = array(
		
	);

	private static $many_many = array(

	);

	private static $many_many_extraFields = array(

    );



	public function getCMSFields() {
		$fields = parent::getCMSFields();
		
		$fields->addFieldToTab('Root.NotLoggedIn', HTMLEditorField::create('NotLoggedInContent'));
		
		
		return $fields;
	}

	public function getSettingsFields() {
		$fields = parent::getSettingsFields();
		
		return $fields;
	}


	public function SortedImages(){
        return $this->Images()->Sort('SortOrder');
    }

}
class MembershipFormPage_Controller extends UserDefinedForm_Controller {

	public function init() {
		parent::init();

		
	}

	public function index() {
		if(!Member::currentUserID()) {
			return $this->customise(
				array('Title' => '', 
					'Content' => DBField::create_field('HTMLText', $this->NotLoggedInContent),
					'Form' => ''
				)
			)->renderWith(
				array('Page')
			);
		}
		return parent::index();
	}
}