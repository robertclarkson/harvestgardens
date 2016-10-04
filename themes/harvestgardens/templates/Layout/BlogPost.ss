<% require themedCSS('blog', 'blog') %>

<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.Filename');"></div>
<% end_if %>
<div class="container content">
	<article>
		<h1>$Title</h1>

		<% if $FeaturedImage %>
			<p class="post-image">$FeaturedImage.setWidth(795)</p>
		<% end_if %>

		<div class="content">$Content</div>

		<% include EntryMeta %>
	</article>

	$Form
	$CommentsForm
</div>

<% include BlogSideBar %>
