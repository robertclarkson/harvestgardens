<?php

use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\Blog\Model\BlogPost;
use SilverStripe\CMS\Controllers\ContentController;
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Control\Session;
use SilverStripe\ORM\FieldType\DBDatetime;
use SilverStripe\View\ArrayData;
use SilverStripe\View\Requirements;
class Page extends SiteTree {

	private static $db = array(
	);

	private static $has_one = array(
		'Image' => Image::class
	);

	public function getCMSFields() {
		$fields = parent::getCMSFields();
		$fields->addFieldToTab('Root.Main', UploadField::create('Image'));
		return $fields;
	}

	public function getSettingsFields() {
		$fields = parent::getSettingsFields();
		// $fields->insertAfter(CheckboxField::create('ShowInFooter'), 'ShowInMenus');
		return $fields;
	}


}
class PageController extends ContentController {

	/**
	 * An array of actions that can be accessed via a request. Each array element should be an action name, and the
	 * permissions or conditions required to allow the user to access it.
	 *
	 * <code>
	 * array (
	 *     'action', // anyone can access this action
	 *     'action' => true, // same as above
	 *     'action' => 'ADMIN', // you must have ADMIN permissions to access this action
	 *     'action' => '->checkAction' // you can only access this action if $this->checkAction() returns true
	 * );
	 * </code>
	 *
	 * @var array
	 */
	private static $allowed_actions = array (
	);

	protected function init() {
		parent::init();
		// You can include any CSS or JS required by your project here.
		// See: http://doc.silverstripe.org/framework/en/reference/requirements
		
		Requirements::themedCSS('bootstrap.min');
		Requirements::themedCSS('site');
		Requirements::themedCSS('style');
		Requirements::themedCSS('ekko-lightbox.min');
		Requirements::themedCSS('hoverex-all');
		Requirements::themedCSS('font-awesome.min');
		Requirements::themedCSS('typography');
		Requirements::themedCSS('layout');

		Requirements::javascript($this->ThemeDir().'/js/jquery-3.1.1.min.js');
		Requirements::javascript($this->ThemeDir().'/js/bootstrap.min.js');

		Requirements::javascript($this->ThemeDir().'/js/retina-1.1.0.js');
		Requirements::javascript($this->ThemeDir().'/js/jquery.hoverdir.js');
		Requirements::javascript($this->ThemeDir().'/js/jquery.hoverex.min.js');
		Requirements::javascript($this->ThemeDir().'/js/ekko-lightbox.min.js');
	  	Requirements::javascript($this->ThemeDir().'/js/jquery.isotope.min.js');
	  	Requirements::javascript($this->ThemeDir().'/js/scripts.js');
	}

	public function GetOne($page) {
		return $page::get()->first();
	}

	public function BlogPosts() {
		return BlogPost::get()->sort('PublishDate DESC');
	}

	public function UpcomingEvents() {
		return Event::get()->filter('EventDate:GreaterThan', DBDatetime::now()->format('yyyy-MM-dd'))->sort('EventDate ASC');
	}

	public function StatusMessage() {
		$session = $this->getRequest()->getSession();
        if($message = $session->get('ActionMessage')){
        	$status = $session->get('ActionStatus');
            $session->clear('ActionStatus');
            $session->clear('ActionMessage');
            
            $data = new ArrayData(array(
                'Message' => $message, 
                'Status' => $status
            ));

            return $data->renderWith('Includes/StatusMessage');
        }
        return false;
	}

	public function setSessionMessage($status = null, $message = null){
		$session = $this->getRequest()->getSession();
        $session->set('ActionStatus', $status);
        $session->set('ActionMessage', $message);
    }

}
