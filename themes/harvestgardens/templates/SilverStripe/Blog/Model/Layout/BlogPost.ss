<% require css('silverstripe/blog: client/dist/styles/main.css') %>

<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.URL');"></div>
<% end_if %>
<div class="container content">
	<article>
		<h1>$Title</h1>

		<% if $FeaturedImage %>
			<p class="post-image">$FeaturedImage.scaleWidth(795)</p>
		<% end_if %>

		<div class="content">$Content</div>

		<% include SilverStripe\\Blog\\EntryMeta %>
	</article>

	$Form
	$CommentsForm
</div>

<% include SilverStripe\\Blog\\BlogSideBar %>
