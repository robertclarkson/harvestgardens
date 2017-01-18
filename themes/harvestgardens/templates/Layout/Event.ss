<% require themedCSS('blog', 'blog') %>

<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.Filename');"></div>
<% end_if %>
<div class="container content">
	<div class="col-xs-12">
		<article>
			<h1>$Title</h1>
			<h4>Happening $EventDate.Ago on $EventDate.Format(jS M Y H:ia)</h4>
			<% if $FeaturedImage %>
				<p class="post-image">$FeaturedImage.setWidth(795)</p>
			<% end_if %>

			<div class="content">$Content</div>

			<% include EntryMeta %>
		</article>

		$Form
		$CommentsForm
	</div>
</div>

<% include BlogSideBar %>
