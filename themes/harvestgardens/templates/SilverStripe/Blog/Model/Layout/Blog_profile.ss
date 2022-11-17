<% require css('silverstripe/blog: client/dist/styles/main.css') %>

<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.URL');"></div>
<% end_if %>
<div class="container content">
	<% include MemberDetails %>

	<% if $PaginatedList.Exists %>
		<h2>Posts by $CurrentProfile.FirstName $CurrentProfile.Surname for $Title:</h2>
		<% loop $PaginatedList %>
			<% include SilverStripe\\Blog\\PostSummary %>
		<% end_loop %>
	<% end_if %>

	$Form
	$CommentsForm

	<% with $PaginatedList %>
		<% include SilverStripe\\Blog\\Pagination %>
	<% end_with %>

</div>

<% include SilverStripe\\Blog\\BlogSideBar %>
