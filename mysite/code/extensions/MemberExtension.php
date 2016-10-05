<?php 

class MemberExtension extends DataExtension {


	public static $summary_fields = [
		'FirstName',
		'Surname',
		'Email',
		'ListGroups',
		'getSubmissions.Count'
	];

	public function getSubmissions() {
		return SubmittedForm::get()->filter('SubmittedByID', $this->owner->ID);
	}

	public function ListGroups() {
		return implode(',',$this->owner->Groups()->Column('Title'));
	}

	public function updateCMSFields(FieldList $fields) {

		$gridfield = Gridfield::create('Submissions', 'Submissions', $this->getSubmissions(), GridFieldConfig_RecordEditor::create());
		$fields->addFieldToTab('Root.Submissions', $gridfield);
	}
}