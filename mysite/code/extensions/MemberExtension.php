<?php 
use SilverStripe\Control\Email\Email;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\GridField\GridField;
use SilverStripe\Forms\GridField\GridFieldConfig_RecordEditor;
use SilverStripe\ORM\DataExtension;
use SilverStripe\UserForms\Model\Submission\SubmittedForm;


class MemberExtension extends DataExtension {
	public static $db = [
		'Address' => 'Text',
		'Phone' => 'Varchar(127)',
		'AgeGroup' => 'Enum("Under 25,25 to 40,4+")',
		'JoinReason' => 'Text',
		'Skills' => 'Text',
		'VoluntaryDonation' => 'Varchar(127)',
		'OtherGardeners' => 'Text'

	];

	private static $has_many = [
		'Votes' => 'Vote'
	];

	public static $summary_fields = [
		'FirstName',
		'Surname',
		'Email',
		'ListGroups',
	];

	public function getSubmissions() {
		return SubmittedForm::get()->filter('SubmittedByID', $this->owner->ID);
	}

	public function ListGroups() {
		return implode(',',$this->owner->Groups()->Column('Title'));
	}

	public function updateCMSFields(FieldList $fields) {

		$gridfield = GridField::create('Submissions', 'Submissions', $this->getSubmissions(), GridFieldConfig_RecordEditor::create());
		$fields->addFieldToTab('Root.Submissions', $gridfield);
	}
}