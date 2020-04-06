<?php

class ProposalsPage extends Page {
	
}

class ProposalsPage_Controller extends Page_Controller {

	private static $allowed_actions = [
		'add',
		'preview',
		'view',
		'Form',
		'submit',
		'preview',
		'QuestionForm',
		'VoteForm',
		'ConclusionForm'
	];
	
	public function loginLink() {
		$loginLink = Controller::join_links(
			'Security',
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
		if($this->request->getVar('session')) {
			$proposal = Session::get('proposal_'.Member::currentUser()->ID);
		}

		$fields = singleton('Proposal')->getFrontEndFields();
		$fields->removeByName('OwnerID');
		$fields->removeByName('Conclusion');
		if($proposal) {
			$fields->setValues($proposal->toMap());
		}
		$actions = new FieldList(
			FormAction::create('PreviewSubmit', 'Preview')
		);

		$required = new RequiredFields([
			'Title'
		]);
		$form = new Form($this, 'Form', $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function PreviewSubmit($data, $form) {
		if(!$member = Member::currentUser()) {
			//must be logged in to add a proposal
			$form->setSessionData($data);
			$formLink = $this->getFormLink();
			return $this->redirect($formLink);
		}
		$proposal = Proposal::create();
		$proposal->update($data);
		$proposal->OwnerID = $member->ID;

		Session::set('proposal_'.$member->ID, $proposal);

		return $this->redirect($this->Link('preview'));
	}

	public function preview() {
		if(!$member = Member::currentUser()) {
			return Security::permissionFailure();
		}

		$proposal = Session::get('proposal_'.$member->ID);
		$questionForm = $this->QuestionForm();
		$questionForm->Actions()->dataFieldByName('action_submitQuestion')->setDisabled(true);
		foreach($questionForm->Fields() as $field) {
			$field->setDisabled(true);
		}
		$voteForm = $this->VoteForm();
		$voteForm->Actions()->dataFieldByName('action_submitVote')->setDisabled(true);
		foreach($voteForm->Fields() as $field) {
			$field->setDisabled(true);
		}
		$conclusionForm = $this->ConclusionForm();
		$conclusionForm->Actions()->dataFieldByName('action_submitConclusion')->setDisabled(true);
		foreach($conclusionForm->Fields() as $field) {
			$field->setDisabled(true);
		}

		return $this->customise([
			'Proposal' => $proposal,
			'BackToFormLink' => Controller::join_links(
				$this->getFormLink(),
				'?session=1'
			),
			'SubmitLink' => Controller::join_links(
				$this->Link(),
				'submit'
			),
			'canSeeQuestionForm' => true,
			'canSeeVoteForm' => true,
			'canSeeConclusionForm' => true,
			'QuestionForm' => $questionForm,
			'VoteForm' => $voteForm,
			'ConclusionForm' => $conclusionForm,
		])->renderWith(['ProposalPreviewPage', 'Page']);
	}

	public function submit() {
		if(!$member = Member::currentUser()) {
			return Security::permissionFailure();
		}

		if(!$proposal = Session::get('proposal_'.Member::currentUser()->ID)){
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
		$canSeeConclusionForm = true;
		if(!$member = Member::currentUser()) {
			$canSeeVoteForm = false;
			$canSeeQuestionForm = false;
			$canSeeConclusionForm = false;
		} else {
			if($proposal->Votes()->find('VoterID', $member->ID)){
				$canSeeVoteForm = false;
			}
			if($proposal->Conclusion) {
				$canSeeVoteForm = false;
				$canSeeQuestionForm = false;
				$canSeeConclusionForm = false;
			}
			if($proposal->OwnerID != $member->ID) {
				$canSeeConclusionForm = false;
			}
		}
		return $this->customise([
			'Proposal' => $proposal,
			'canSeeQuestionForm' => $canSeeQuestionForm,
			'canSeeVoteForm' => $canSeeVoteForm,
			'canSeeConclusionForm' => $canSeeConclusionForm
		])->renderWith(['ProposalViewPage', 'Page']);

	}

	public function QuestionForm() {
		$fields = singleton('QnA')->getFrontEndFields();
		$fields->removeByName('ProposalID');
		$fields->removeByName('Answer');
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
		$this->validateFormSubmission($data, $form);
		
		$question = QnA::create();
		$question->update($data);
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
		$this->validateFormSubmission($data, $form);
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
		if($proposal=Proposal::get()->byID($this->request->Param('ID'))){
			$fields->push(HiddenField::create('ProposalID', 'ProposalID')->setValue($proposal->ID));
		}

		$actions = new FieldList(
			FormAction::create('submitQuestion', 'Submit')
		);

		$required = new RequiredFields([
			'Answer'
		]);
		$form = new Form($this, 'QuestionForm', $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function submitAnswer($data, $form) {
		$this->validateFormSubmission($data, $form);
		if(
			!isset($data['QuestionID']) || 
				!$data['QuestionID'] || 
				!$question = Question::get()->byID($data['QuestionID'])
		) {
			$form->setSessionData($data);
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
		
		$question = QnA::create();
		$question->update($data);
		$question->write();

		return $this->redirect(Controller::join_links(
			$this->Link(),
			'view',
			$data['ProposalID']
		));
	}

	public function ConclusionForm() {
		$fields = FieldList::create();
		$fields->push(TextareaField::create('Conclusion'));
		if($proposal=Proposal::get()->byID($this->request->Param('ID'))){
			$fields->push(HiddenField::create('ProposalID', 'ProposalID')->setValue($proposal->ID));
		}

		$actions = new FieldList(
			FormAction::create('submitConclusion', 'Submit')
		);

		$required = new RequiredFields([
			'Conclusion'
		]);
		$form = new Form($this, 'ConclusionForm', $fields, $actions);
		$form->setValidator($required);

		return $form;
	}

	public function submitConclusion($data, $form) {
		$this->validateFormSubmission($data, $form);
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
		if(!isset($data['ProposalID']) || !$data['ProposalID']) {
			return $this->redirect(Controller::join_links($this->Link(), 'view'));
		}
		$proposal = Proposal::get()->byID($data['ProposalID']);
		if(!$proposal) {
			//if the proposal does not exist
			return $this->redirect(Controller::join_links($this->Link(), 'view', $data['ProposalID']));
		}
		if(!$member = Member::currentUser()) {
			$form->setSessionData($data);
			$this->setSessionMessage('danger', 'You must be logged in to submit an answer.');
			return $this->redirect(Controller::join_links(
				$this->Link(),
				'view',
				$data['ProposalID']
			));
		}
		if($proposal->Conclusion) {
			//if there is a conclusion
			//cant submit a conclusion
			$this->setSessionMessage('danger', 'This proposal has been closed.');
			return $this->redirect(Controller::join_links(
				$this->Link(),
				'view',
				$data['ProposalID']
			));
		}
		return true;
	}

}