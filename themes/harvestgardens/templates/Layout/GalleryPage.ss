<div id="portfoliowrap">
	<h3>$Title</h3>
	<div class="portfolio-centered">
	    <div class="recentitems portfolio">
			<% loop $SortedImages %>
			<div class="portfolio-item graphic-design">
				<div class="he-wrap tpl6">
				<a data-toggle="lightbox" data-gallery="example-gallery" href="$URL" >
					<img src="$Fill(500,350).URL" alt="">
					<div class="he-view">
						<div class="bg a0" data-animate="fadeIn">
							<div class="dmbutton a2" data-animate="fadeInUp">
	                        	<i class="fa fa-search"></i>
	                        </div>
	                	</div><!-- he bg -->
					</div><!-- he view -->		
	            </a>
				</div><!-- he wrap -->
			</div><!-- end col-12 -->
			<% end_loop %>
		</div>
	</div>
</div>