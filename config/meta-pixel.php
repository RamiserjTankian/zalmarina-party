<?php

return [
    'enabled' => env('META_PIXEL_ENABLED', false),
    'id' => env('META_PIXEL_ID'),
    'auto_track' => env('META_PIXEL_AUTO_TRACK', true),
    'track_pageview' => env('META_PIXEL_TRACK_PAGEVIEW', true),
];
