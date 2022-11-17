<?php

use SilverStripe\Blog\Model\Blog;

class Events extends Blog {
	
	/**
     * @var array
     */
    private static $allowed_children = array(
        'Event',
    );


}