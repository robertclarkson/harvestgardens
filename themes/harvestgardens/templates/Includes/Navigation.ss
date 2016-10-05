<ul class="nav navbar-nav nav-hover">
	<% loop $Menu(1) %>
		<% if Children %>
			<li class="<% if isCurrent || isSection %>active<% end_if %> $LinkingMode dropdown">
				<a href="#" class="dropdown-toggle">$MenuTitle.XML <span class="caret"></span></a>
				<ul class="dropdown-menu" role="menu">
					<% loop Children %>
						<li class="<% if isCurrent || isSection %>active<% end_if %>">
							<a href="$Link" title="$Title.XML">
								$MenuTitle.XML
							</a>
						</li>
					<% end_loop %>
				</ul>
			</li>
		<% else %>
			<li class="<% if isCurrent || isSection %>active<% end_if %> $LinkingMode <% if URLSegment = home %>hidden-xs hidden-sm<% end_if %>">
				<a href="$Link" title="$Title.XML">$MenuTitle.XML</a>
			</li>
		<% end_if %>
	<% end_loop %>
		<li class="dropdown">
			<a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-user"></i> <% if Member.CurrentUser %>$Member.CurrentUser.FirstName<% else %>Gardener<% end_if %> <span class="caret"></span></a>
			<ul class="dropdown-menu">
				<% if Member.CurrentUser %>
					<li><a href="Security/logout">Logout</a></li>
					<% if Member.CurrentUser.inGroup(Administrators) %>
						<li><a href="admin">Admin</a></li>
					<% end_if %>
				<% else %>
					<li><a href="Security/login">Login</a></li>
					<li><a href="$GetOne(MemberProfilePage).Link">Register</a></li>
				<% end_if %>
			</ul>
		</li>
	<% if IncludeAccountLink %>
		<li class="">
			<a href="account" title="$Title.XML">Account</a>
		</li>
	<% end_if %>
</ul>