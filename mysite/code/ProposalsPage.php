<?php

use SilverStripe\Security\Security;
use SilverStripe\Control\Controller;
use SilverStripe\ORM\PaginatedList;
use SilverStripe\Security\Member;
use SilverStripe\Control\Session;
use SilverStripe\Forms\FormAction;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\RequiredFields;
use SilverStripe\Forms\Form;
use SilverStripe\Forms\HiddenField;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\OptionsetField;
use SilverStripe\Forms\TextareaField;
use SilverStripe\View\ArrayData;


class ProposalsPage extends Page {
	
}

class ProposalsPage_Controller extends PageController {

	private static $allowed_actions = [
		'add',
		'preview',
		'view',
		'Form',
		'submit',
		'preview',
		'QuestionForm',
		'VoteForm',
		'DecisionForm',
		'AnswerForm'
	];
	
	public function loginLink() {
		$loginLink = Controller::join_links(
			Security::class,
			'login',
			'?BackURL='.$this->Link()
		);
		return $loginLink;
	}

	public function PaginatedProposals() {
		$list = Proposal::get()->sort('Created', 'DESC');
		$paginatedList = new PaginatedList($list, $this->getRequest());
		return $paginatedList;
	}

	public function getFormLink() {
		return Controller::join_links(
			$this->Link(),
			'add'
		);
	}

	public function add() {
		if(!Member::currentUser()) {
			//must be logged in to add a proposal
			return Security::permissionFailure();
		}
		return $this->renderWith(['AddProposalPage', 'Page']);
	}

	public function Form() {
		$proposal = null;
		$session = $this->getRequest()->getSession();
		if($this->request->getVar('session')) {
			$proposal = $session->get('proposal_'.Member::currentUser()->ID);
		}

		$fields = singleton('Proposal')->getFrontEndFields();
		$fields->removeByName('OwnerID');
		$fields->removeByName('Decision');
		if($proposal) {
			$fields->setValues($proposal->toMap());
		}
		$actions = new FieldList(
			FormAction::create('PreviewSubmit', 'Preview')
		);

		$required = new RequiredFields([
			'Title'
		]);
		$form = new Form($this, Form::class, $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function PreviewSubmit($data, $form) {
		if(!$member = Member::currentUser()) {
			//must be logged in to add a proposal
			$form->loadDataFrom($data);
			$formLink = $this->getFormLink();
			return $this->redirect($formLink);
		}
		$proposal = Proposal::create();
		$proposal->update($data);
		$proposal->OwnerID = $member->ID;

		$session = $this->getRequest()->getSession();
		$session->set('proposal_'.$member->ID, $proposal);

		return $this->redirect($this->Link('preview'));
	}

	public function preview() {
		if(!$member = Member::currentUser()) {
			return Security::permissionFailure();
		}

		$session = $this->getRequest()->getSession();
		$proposal = $session->get('proposal_'.$member->ID);

		return $this->customise([
			'Proposal' => $proposal,
			'BackToFormLink' => Controller::join_links(
				$this->getFormLink(),
				'?session=1'
			),
			'SubmitLink' => Controller::join_links(
				$this->Link(),
				'submit'
			)
		])->renderWith(['ProposalPreviewPage', 'Page']);
	}

	public function submit() {
		if(!$member = Member::currentUser()) {
			return Security::permissionFailure();
		}

		$session = $this->getRequest()->getSession();
		if(!$proposal = $session->get('proposal_'.Member::currentUser()->ID)){
			//if there is no proposal in session
			//go back to the form
			$this->Form()->sessionMessage(
				_t("Form.CSRF_EXPIRED_MESSAGE", "Your session has expired. Please re-submit the form."),
				"warning"
			);
			return $this->redirect($this->getFormLink());
		}

		$proposal->write();
		//creator of the proposal automatically vote for in favor of
		//with a reason of "created this proposal"
		$vote = Vote::create();
		$vote->ProposalID = $proposal->ID;
		$vote->VoterID = $member->ID;
		$vote->Opinion = 'I am in favour of the proposal';
		$vote->Reason = 'Created this proposal';
		$vote->write();

		return $this->redirect($this->Link());
	}

	public function ViewLink($id = null) {
		return Controller::join_links(
			$this->Link(),
			'view',
			$id
		);
	}

	public function view() {
		if(!$proposal=Proposal::get()->byID($this->request->Param('ID'))){
			return $this->httpError(404);
		}
		$canSeeVoteForm = true;
		$canSeeQuestionForm = true;
		$canSeeDecisionForm = true;
		if(!$member = Member::currentUser()) {
			$canSeeVoteForm = false;
			$canSeeQuestionForm = false;
			$canSeeDecisionForm = false;
		} else {
			if($proposal->Votes()->find('VoterID', $member->ID)){
				$canSeeVoteForm = false;
			}
			if($proposal->Decision) {
				$canSeeVoteForm = false;
				$canSeeQuestionForm = false;
				$canSeeDecisionForm = false;
			}
			if($proposal->OwnerID != $member->ID) {
				$canSeeDecisionForm = false;
			}
		}
		return $this->customise([
			'Proposal' => $proposal,
			'canSeeQuestionForm' => $canSeeQuestionForm,
			'canSeeVoteForm' => $canSeeVoteForm,
			'canSeeDecisionForm' => $canSeeDecisionForm
		])->renderWith(['ProposalViewPage', 'Page']);

	}

	public function QuestionForm() {
		$fields = singleton('QnA')->getFrontEndFields();
		$fields->removeByName('ProposalID');
		$fields->removeByName('Answer');
		$fields->removeByName('QuestionerID');
		if($proposal=Proposal::get()->byID($this->request->Param('ID'))){
			$fields->push(HiddenField::create('ProposalID', 'ProposalID')->setValue($proposal->ID));
		}

		$actions = new FieldList(
			FormAction::create('submitQuestion', 'Submit')
		);

		$required = new RequiredFields([
			'Question'
		]);
		$form = new Form($this, 'QuestionForm', $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function submitQuestion($data, $form) {
		$validate = $this->validateFormSubmission($data, $form);
		if($validate->redirectURL) return $this->redirect($validate->redirectURL);
		
		$question = QnA::create();
		$question->update($data);
		$question->QuestionerID = Member::currentUser()->ID;
		$question->write();

		return $this->redirect(Controller::join_links(
			$this->Link(),
			'view',
			$data['ProposalID']
		));
	}

	public function VoteForm() {
		$fields = FieldList::create();
		$fields->push(LiteralField::create('title','<h2>Vote on proposal</h2>'));
		$fields->push(OptionsetField::create('Opinion', '', singleton('Vote')->dbObject('Opinion')->enumValues()));
		$fields->push(TextareaField::create('Reason', 'Comments'));
		if($proposal=Proposal::get()->byID($this->request->Param('ID'))){
			$fields->push(HiddenField::create('ProposalID', 'ProposalID')->setValue($proposal->ID));
		}

		$actions = new FieldList(
			FormAction::create('submitVote', 'Submit')
		);

		$required = new RequiredFields([
			'Opinion'
		]);
		$form = new Form($this, 'VoteForm', $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function submitVote($data, $form) {
		$validate = $this->validateFormSubmission($data, $form);
		if($validate->redirectURL) return $this->redirect($validate->redirectURL);
		$proposal = Proposal::get()->byID($data['ProposalID']);
		$member = Member::currentUser();
		if($proposal->Votes()->find('VoterID', $member->ID)) {
			//if the member has already voted
			$form->loadDataFrom($data);
			$this->setSessionMessage('danger', 'You have already vote');
			return $this->redirect(Controller::join_links($this->Link(), 'view', $data['ProposalID']));
		}

		$vote = Vote::create();
		$vote->update($data);
		$vote->VoterID = $member->ID;
		$vote->write();

		return $this->redirect(Controller::join_links(
			$this->Link(),
			'view',
			$data['ProposalID']
		));
	}

	public function AnswerForm() {
		$fields = singleton('QnA')->getFrontEndFields();
		$fields->removeByName('ProposalID');
		$fields->removeByName('Question');
		$fields->removeByName('QuestionerID');
		if($proposal=Proposal::get()->byID($this->request->Param('ID'))){
			$fields->push(HiddenField::create('ProposalID', 'ProposalID')->setValue($proposal->ID));
		}

		$actions = new FieldList(
			FormAction::create('submitAnswer', 'Submit')
		);

		$required = new RequiredFields([
			'Answer'
		]);
		$form = new Form($this, 'AnswerForm', $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function submitAnswer($data, $form) {
		$validate = $this->validateFormSubmission($data, $form);
		if($validate->redirectURL) return $this->redirect($validate->redirectURL);
		if(
			!isset($data['QuestionID']) || 
				!$data['QuestionID'] || 
				!$question = QnA::get()->byID($data['QuestionID'])
		) {
			$form->loadDataFrom($data);
			$this->setSessionMessage('danger', 'Question does not exist.');
			return $this->redirect(Controller::join_links(
				$this->Link(),
				'view',
				$data['ProposalID']
			));
		}
		if($question->Answer) {
			// if there is already an answer
			// cant submit an answer
			$this->setSessionMessage('danger', 'This question has been answered.');
			return $this->redirect(Controller::join_links(
				$this->Link(),
				'view',
				$data['ProposalID']
			));
		}
		
		$question->update($data);
		$question->write();

		return $this->redirect(Controller::join_links(
			$this->Link(),
			'view',
			$data['ProposalID']
		));
	}

	public function DecisionForm() {
		$fields = FieldList::create();
		$fields->push(TextareaField::create('Decision'));
		if($proposal=Proposal::get()->byID($this->request->Param('ID'))){
			$fields->push(HiddenField::create('ProposalID', 'ProposalID')->setValue($proposal->ID));
		}

		$actions = new FieldList(
			FormAction::create('submitDecision', 'Submit')
		);

		$required = new RequiredFields([
			'Decision'
		]);
		$form = new Form($this, 'DecisionForm', $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function submitDecision($data, $form) {
		$validate = $this->validateFormSubmission($data, $form);
		if($validate->redirectURL) return $this->redirect($validate->redirectURL);
		$proposal = Proposal::get()->byID($data['ProposalID']);
		$proposal->update($data);
		$proposal->write();

		return $this->redirect(Controller::join_links(
			$this->Link(),
			'view',
			$data['ProposalID']
		));
	}

	public function validateFormSubmission($data, $form) {
		$redirectURL = false;
		if(!isset($data['ProposalID']) || !$data['ProposalID']) {
			$redirectURL = Controller::join_links($this->Link(), 'view');
		}
		$proposal = Proposal::get()->byID($data['ProposalID']);
		if(!$proposal) {
			//if the proposal does not exist
			$redirectURL = Controller::join_links($this->Link(), 'view', $data['ProposalID']);
		}
		if(!$member = Member::currentUser()) {
			$form->loadDataFrom($data);
			$this->setSessionMessage('danger', 'You must be logged in to submit an answer.');
			$redirectURL = Controller::join_links(
				$this->Link(),
				'view',
				$data['ProposalID']
			);
		}
		if($proposal->Decision) {
			//if there is a Decision
			//cant submit a Decision
			$this->setSessionMessage('danger', 'This proposal has been closed.');
			$redirectURL = Controller::join_links(
				$this->Link(),
				'view',
				$data['ProposalID']
			);
		}
		return new ArrayData([
			'redirectURL' => $redirectURL
		]);
	}

}