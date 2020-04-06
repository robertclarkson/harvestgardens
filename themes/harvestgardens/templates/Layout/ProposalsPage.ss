
<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.Filename');"></div>
<% end_if %>
<div class="container content">

	<div class="col-lg-9 typography" role="main">
		<% if Member.currentUser %>
		<p class="text-right">
			<a href="$Link(add)" class="btn btn-default" aria-label="Left Align">
  				<span class="glyphicon glyphicon-plus" aria-hidden="true"></span> Add a proposal
			</a>
		</p>
		<% else %>
		<p>Please <a href="$LoginLink">login</a> to submit a proposal.</p>
		<% end_if %>
		$Content
		<% if PaginatedProposals %>
			<% loop PaginatedProposals %>
			<a href="$Top.ViewLink($ID)">
				<div class="panel panel-default proposal-list-box">
				  	<div class="panel-heading">$Title (<% if Decision %>Decided<% else %>In progress of<% end_if %>) - $ForVotes For / $AgainstVotes Against</div>
				  	<div class="panel-body">
				    	$Description.LimitWordCountXML(15)
				    	<p class="proposal-date">Proposed by $Owner.Name on $Created.Date</p>
				  	</div>
				</div>
			</a>
			<% end_loop %>
			<% if $PaginatedProposals.MoreThanOnePage %>
				<% if $PaginatedProposals.NotFirstPage %>
					<a class="prev" href="$PaginatedProposals.PrevLink">Prev</a>
				<% end_if %>
				<% loop $PaginatedProposals.Pages %>
					<% if $CurrentBool %>
						$PageNum
					<% else %>
						<% if $Link %>
							<a href="$Link">$PageNum</a>
						<% else %>
							...
						<% end_if %>
					<% end_if %>
				<% end_loop %>
				<% if $PaginatedProposals.NotLastPage %>
					<a class="next" href="$PaginatedProposals.NextLink">Next</a>
				<% end_if %>
			<% end_if %>
		<% else %>
		<p>There are no proposals.</p>
		<% end_if %>
	</div>
	<div class="col-lg-3" role="complementary">
		<% include SideBar %>
	</div>

</div>