
<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.Filename');">
		<div class="overlap">
			<div class="container">
				<div class=" col-sm-5 overlay">
					$Overlay
				</div>
			</div>
		</div>
	</div>
<% end_if %>
<div class="container content">
	<div class="row">
		<div class="col-sm-7 typography" role="main">
			$Content
			$Form
		</div>
		<div class="col-sm-5" role="complementary">
			<div class="facebook-widget">
				<h3><br />Latest News</h3>
				<hr />
				<% loop BlogPosts.Limit(2) %>
					<h4><a href="$Link">$Title</a></h4>
					<p>
						$Excerpt<br />
						<a class="" href="$Link">Read More ...</a>
					</p>
					<hr />
				<% end_loop %>
			</div>
			<div class="facebook-widget">
				$FacebookWidget
			</div>
			<% include SideBar %>
		</div>
	</div>
</div>