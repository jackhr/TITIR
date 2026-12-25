<?php

/*
 * Old URL => new URL. Each is a permanent (301) redirect; any query string is kept.
 * Trailing slashes are handled by core; redirects that need a lookup (index.php?page=, the old rental form, images)
 * are in app/routes.php.
 */

return [
    '/faq.php' => '/faq',
    '/contact.php' => '/contact',
    '/antigua.php' => '/',
    '/general-information.php' => '/faq',
];
