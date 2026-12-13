<?php

/*
 * The House: registry of rooms (front-end navigation).
 *
 * Add a room:
 *   1. add an entry here (key => route name + icon from partials/icons.blade.php)
 *   2. add its palette in public/css/core/themes.css  ([data-room="key"])
 *   3. add public/css/rooms/key.css (and optionally public/js/rooms/key.js)
 *   4. add lang strings under house.rooms.key
 *   5. in the page: @section('room', 'key')
 */
return [
    'items' => [
        'hall'        => ['route' => 'home',            'icon' => 'hall'],
        'workshop'    => ['route' => 'workshop',        'icon' => 'gear'],
        'apothecary'  => ['route' => 'shop.index',      'icon' => 'flask'],
        'observatory' => ['route' => 'courses.index',   'icon' => 'star'],
        'study'       => ['route' => 'posts.index',     'icon' => 'pen'],
        'post'        => ['route' => 'post',            'icon' => 'mail'],
        'library'     => ['route' => 'portfolio.index', 'icon' => 'books'],
    ],

    // CSS loaded by every page (in order). Room CSS is appended automatically.
    'css' => ['core/fonts', 'core/tokens', 'core/themes', 'core/base', 'core/layout', 'core/components', 'core/forms', 'core/prose', 'core/art'],
];
