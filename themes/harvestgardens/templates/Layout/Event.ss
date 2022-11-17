<% require css('silverstripe/blog: client/dist/styles/main.css') %>

<% if $Image %>
	<div class="banner-image" style="background-image:url('$Image.URL');"></div>
<% end_if %>
<div class="container content">
	<div class="col-xs-12">
		<article>
			<h1>$Title</h1>
			<h4>Happening $EventDate.Ago on $EventDate.Format(jS M Y H:ia)</h4>
			<% if $FeaturedImage %>
				<p class="post-image">$FeaturedImage.scaleWidth(795)</p>
			<% end_if %>

			<div class="content">$Content</div>

			<% include SilverStripe\\Blog\\EntryMeta %>
		</article>

		$Form
		$CommentsForm
	</div>
</div>

<% include SilverStripe\\Blog\\BlogSideBar %>
