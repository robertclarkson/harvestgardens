<div class="post-summary">
	<h2>
		<a href="$Link" title="<%t Blog.ReadMoreAbout "Read more about '{title}'..." title=$Title %>">
			<% if $MenuTitle %>$MenuTitle
			<% else %>$Title<% end_if %>
		</a>
	</h2>
	<% if EventDate %>
	<p><small>On $EventDate.Format(jS M Y H:ia)</small></p>
	<% end_if %>
	<p class="post-image">
		<a href="$Link" title="<%t Blog.ReadMoreAbout "Read more about '{title}'..." title=$Title %>">
			$FeaturedImage.scaleWidth(795)
		</a>
	</p>

	<% if $Summary %>
		$Summary
	<% else %>
		<p>$Excerpt</p>
	<% end_if %>
	    <p>
			<a href="$Link">
				<%t Blog.ReadMoreAbout "Read more &gt;" title=$Title %>
			</a>
		</p>

	<% include EntryMeta %>
</div>
