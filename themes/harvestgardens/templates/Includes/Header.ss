<div style="height:70px;"></div>
<header class="header">
	<div class="navbar navbar-default navbar-fixed-top" role="navigation">
	  <div class="container">
	    <div class="navbar-header">
	      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
	        <span class="sr-only">Toggle navigation</span>
	        <span class="icon-bar"></span>
	        <span class="icon-bar"></span>
	        <span class="icon-bar"></span>
	      </button>
	      <a class="logo navbar-brand" href="$BaseHref">
	      	<img class="logo" src="$SiteConfig.Logo.Filename" /> 
	      </a>
	      <a class="navbar-brand title" href="$BaseHref">
	      	$SiteConfig.Title<br />
	      	$SiteConfig.Tagline
	      </a>
	    </div>
	    <% if $Menu(1) %>
	    <div class="navbar-collapse collapse navbar-right">
	      <% include Navigation IncludeChildren=true %>
	    </div><!--/.nav-collapse -->
	    <% end_if %>
	  </div>
	</div>
</header>