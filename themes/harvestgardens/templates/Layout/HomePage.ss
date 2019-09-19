
<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.Filename');">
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
				<div class="col-sm-4 col-md-3 col-xs-6 pull-right overlay">
					<div class="chicken-cam-section">
						<div class="col-sm-12">
							<h2>Chicken Cam</h2>
						</div>
						<% if ChickenCamPage %>
							<div class="col-sm-12">
								<a href="$ChickenCamPage.Link">
									<img src="$ChickenCamPage.ChickenCamImage" width="200" />
								</a>
							</div>
							<div class="col-sm-12">
								<h3>Status: <a href="$ChickenCamPage.Link">Online</a></h3>
								<p>Pecking in progress....</p>
								<p>Click image for ultra zoom</p>
							</div>
						<% else %>
							<div class="col-sm-12">
								<img src="$Themedir/images/Broken-Egg-Shell.jpg" width="200" />
							</div>
							<div class="col-sm-12">
								<h3>Status: OFFLINE</h3>
								<p>Pecking Problem....</p>
							</div>
						<% end_if %>
						<div class="clearfix"></div>
					</div>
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
			<div class="col-sm-12">
				<h2>Chicken Cam</h2>
			</div>
			<% if ChickenCamPage %>
					<div class="col-sm-4">
						<a href="$ChickenCamPage.Link">
							<img src="$ChickenCamPage.ChickenCamImage" width="200" />
						</a>
					</div>
					<div class="col-sm-8">
						<h3>Cam Status: <a href="$ChickenCamPage.Link">Online</a></h3>
						<p>Pecking in progress....</p>
						<p>Click image for ultra zoom</p>
					</div>
			<% else %>
					<div class="col-sm-4">
						<img src="$ChickenCamPage.ChickenCamImage" width="200" />
					</div>
					<div class="col-sm-8">
						<h3>Cam Status: OFFLINE</h3>
						<p>Pecking Problem....</p>
					</div>
			<% end_if %>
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