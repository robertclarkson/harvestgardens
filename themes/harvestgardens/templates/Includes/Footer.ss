<footer class="footer">
	<div id="footerwrap">
		<div class="container">
		 	<div class="row">
		 		<div class="col-sm-4">
		 			<h4>Quicklinks</h4>
		 			<div class="hline-w"></div>
		 			<% loop Menu(1) %>
						<a href="$Link">$MenuTitle</a><br />
						<% if ShowChildren && Children %>
							<ul class="footer_links">
								<% loop Children %>
									<li class="footer_link"><a href="$Link">$MenuTitle</a></li>
								<% end_loop %>
							</ul>
						<% end_if %>
					<% end_loop %>
		 		</div>
		 		<div class="col-sm-4">
		 			<h4>Social Links</h4>
		 			<div class="hline-w"></div>
		 			<p>
		 				<% if SiteConfig.Facebook %>
		 					<a target="_new" href="$SiteConfig.Facebook">
		 					<i class="ion-social-facebook"></i>
		 					</a>
		 				<% end_if %>
		 			</p>
		 		</div>
		 		<div class="col-sm-4">
		 			<h4>Contact</h4>
		 			<div class="hline-w"></div>
		 			$SiteConfig.FooterContact
		 		</div>
		 	
		 	</div><!--/row -->
		 	<p><small><a href="http://robertclarkson.net">Website donated by Robert Clarkson</a></small></p>
		</div><!--/container -->
	</div><!--/footerwrap -->
</footer>
$BetterNavigator