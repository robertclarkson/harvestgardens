<?php

use SilverStripe\Admin\ModelAdmin;

class ProposalAdmin extends ModelAdmin {

	private static $managed_models = [
        'Proposal',
    ];

    private static $url_segment = 'proposals';

    private static $menu_title = 'Proposal Admin';
}