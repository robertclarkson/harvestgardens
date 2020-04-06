<div class="container">

	<div class="typography" role="main">
		<% with Proposal %>
		<h1>Proposal</h1>
		<h2>$Title</h2>
		<p class="proposal-date">Proposed by $Owner.Name on $Created.Date</p>
		<p>$Description</p>
		<h3>Questions</h3>
		<% if QnAs %>
			<% loop QnAs %>
			<div class="panel panel-default">
			  	<div class="panel-heading">Q.<% if Questioner %> ($Questioner.Name)<% end_if %> $Question</div>
			  	<div class="panel-body">
			  		A. (<% if not Answer %>This question has not been answered yet<% else %>$Up.Owner.Name<% end_if %>)
			  		<% if not Answer && Up.OwnerID == Top.Member.CurrentMember.ID && not Up.Decision %>
			  		<% with $Top.AnswerForm %>

				  		<% if $IncludeFormTag %>
						<form $AttributesHTML>
						<% end_if %>
							<% if $Message %>
							<p id="{$FormName}_error" class="message $MessageType">$Message</p>
							<% else %>
							<p id="{$FormName}_error" class="message $MessageType" style="display: none"></p>
							<% end_if %>

							<fieldset>
							<% if $Legend %><legend>$Legend</legend><% end_if %>
							<% loop $Fields %>
							$FieldHolder
							<% end_loop %>
					<% end_with %>

							<input type="hidden" name="QuestionID" value="$ID" class="hidden" id="Form_QuestionForm_ID">

					<% with $Top.AnswerForm %>
							<div class="clear"><!-- --></div>
							</fieldset>

							<% if $Actions %>
							<div class="Actions">
							<% loop $Actions %>
							$Field
							<% end_loop %>
							</div>
							<% end_if %>
						<% if $IncludeFormTag %>
						</form>
						<% end_if %>

			  		<% end_with %>
			  		<% else_if Answer %>
			    	$Answer
			    	<% end_if %>
			  	</div>
			</div>
			<% end_loop %>
		<% else %>
		<p>There are no questions yet.</p>
		<% end_if %>
		<% end_with %>
		<% if canSeeQuestionForm %>
		$QuestionForm
		<% end_if %>
		<% if canSeeVoteForm %>
		$VoteForm
		<% end_if %>

		<h3><% if Proposal.Decision %>Results<% else %>Voting in progress<% end_if %></h3>
		<div class="results-container">
			<table class="table">
				<tr>
					<td colspan="2">
						<h4>I am neither in favour of nor against the proposal</h4>
						<ul>
							<% if Proposal.Votes.filter('Opinion', 'I am neither in favour of nor against the proposal') %>
							<% loop Proposal.Votes.filter('Opinion', 'I am neither in favour of nor against the proposal') %>
							<li>$Voter.Name  <% if Reason %><br/>Comments: $Reason<% end_if %></li>
							<% end_loop %>
							<% else %>
							<li>-</li>
							<% end_if %>
						</ul>
					</td>
				</tr>
				<tr>
					<td>
						<h3>Against ($Proposal.AgainstVotes)</h3>
					</td>
					<td>
						<h3>In favour of ($Proposal.ForVotes)</h3>
					</td>
				</tr>
				<tr>
					<td width="50%">
						<h4>I am against the proposal for the following reason</h4>
						<ul>
							<% if Proposal.Votes.filter('Opinion', 'I am against the proposal for the following reason') %>
							<% loop Proposal.Votes.filter('Opinion', 'I am against the proposal for the following reason') %>
							<li>$Voter.Name  <% if Reason %><br/>Comments: $Reason<% end_if %></li>
							<% end_loop %>
							<% else %>
							<li>-</li>
							<% end_if %>
						</ul>
						<h4>I am against the proposal unless the following conditions are also met</h4>
						<ul>
							<% if Proposal.Votes.filter('Opinion', 'I am against the proposal unless the following conditions are also met') %>
							<% loop Proposal.Votes.filter('Opinion', 'I am against the proposal unless the following conditions are also met') %>
							<li>$Voter.Name  <% if Reason %><br/>Comments: $Reason<% end_if %></li>
							<% end_loop %>
							<% else %>
							<li>-</li>
							<% end_if %>
						</ul>
					</td>
					<td width="50%">
						<h4>I am in favour of the proposal</h4>
						<ul>
							<% if Proposal.Votes.filter('Opinion', 'I am in favour of the proposal') %>
							<% loop Proposal.Votes.filter('Opinion', 'I am in favour of the proposal') %>
							<li>$Voter.Name  <% if Reason %><br/>Comments: $Reason<% end_if %></li>
							<% end_loop %>
							<% else %>
							<li>-</li>
							<% end_if %>
						</ul>
						<h4>I am in favour of the proposal with the following condition</h4>
						<ul>
							<% if Proposal.Votes.filter('Opinion', 'I am in favour of the proposal with the following conditions') %>
							<% loop Proposal.Votes.filter('Opinion', 'I am in favour of the proposal with the following conditions') %>
							<li>$Voter.Name  <% if Reason %><br/>Comments: $Reason<% end_if %></li>
							<% end_loop %>
							<% else %>
							<li>-</li>
							<% end_if %>
						</ul>
					</td>
				</tr>
			</table>
		</div>

		<% if canSeeDecisionForm %>
		$DecisionForm
		<% end_if %>
		<% if Proposal.Decision %>
		<h3>Decision</h3>
		<p>$Proposal.Decision</p>
		<% end_if %>
	</div>

</div>