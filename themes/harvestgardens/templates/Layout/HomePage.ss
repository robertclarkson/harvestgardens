
<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.URL');">
		<div class="overlap">
			<div class="container">
				
				<div class="col-sm-5 overlay">
					<h2>Upcoming Events</h2>
					<% if UpcomingEvents %>
						<% loop UpcomingEvents %>
							<h3><a href="$Link">$Title</a> <small>$EventDate.Format(jS M Y) </small></h3> 
							<p>$Content.FirstSentence <a href="$Link">Read More &gt;</a></p>
						<% end_loop %>
					<% else %>
						<p>No upcoming events scheduled</p>
					<% end_if %>
				</div>
				
			</div>
			
		</div>
	</div>
<% end_if %>
<div class="container content">
	<div class="col-sm-7 typography" role="main">
		$Content
		$Form
			<p>&nbsp;</p>

		<div class="chicken-cam-section">
			
			<div class="clearfix"></div>
			<p>&nbsp;</p>
			<div class="clearfix"></div>
		</div>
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