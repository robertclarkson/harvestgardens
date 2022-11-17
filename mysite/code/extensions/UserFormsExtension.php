<?php

use SilverStripe\ORM\DataExtension;

class UserFormsExtension extends DataExtension {

	public function updateFormFields($fields) {
		foreach($fields as $field){
			echo get_class($field).' ';
			foreach($field->FieldList() as $f){
				echo get_class($f).' ';

				$f->addExtraClass('form-control');
			}
		}	
	}

	public function updateForm(){
		$this->owner->enableSpamProtection();
	}
	
}