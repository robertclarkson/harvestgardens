<?php

use SilverStripe\i18n\i18n;

// The Swift Mailer classes bundled with framework 4.11 use the array-callable
// syntax PHP 8.1+ deprecates. A Mailer is built on every login (Member::onBeforeWrite),
// so in dev mode the notice is rendered before the session cookie headers go out and
// login dies with "Cookie 'alc_enc' can't be set". Live mode already excludes these
// (BaseKernel::bootPHP) - do the same in dev/test so a deprecation can't break headers.
error_reporting(error_reporting() & ~E_DEPRECATED & ~E_USER_DEPRECATED);

// Set the site locale
i18n::set_locale('en_US');