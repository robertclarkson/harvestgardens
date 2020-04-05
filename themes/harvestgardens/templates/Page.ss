<!DOCTYPE html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->

<% include Head %>
	<body class="$ClassName">
		<% include Header %>
		<%-- include Header LogoURL='mysite/images/logo.jpg' --%>
		<div class="layout">
			$StatusMessage
			$Layout
		</div>
		<% include Footer %>
	</body>
</html>
