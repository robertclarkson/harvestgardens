
<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.Filename');"></div>
<% end_if %>
<div class="container content">
	<div class="row">
		<div class="col-lg-9 typography" role="main">
			<h1 class="pagetitle">$Title</h1>
			$Content
			$Form
		</div>
		<div class="col-lg-3" role="complementary">
			<% include SideBar %>
		</div>
	</div>
</div>