<?php

return [
    'enabled' => env('ANALYTICS_ENABLED', true),
    'track_pageviews' => env('ANALYTICS_TRACK_PAGEVIEWS', true),
    'track_events' => env('ANALYTICS_TRACK_EVENTS', true),
    'track_clicks' => env('ANALYTICS_TRACK_CLICKS', true),
    'track_forms' => env('ANALYTICS_TRACK_FORMS', true),
    'track_engagement' => env('ANALYTICS_TRACK_ENGAGEMENT', true),
    'sample_rate' => env('ANALYTICS_SAMPLE_RATE', 1),
    'session_timeout' => env('ANALYTICS_SESSION_TIMEOUT', 30),
    'dashboard_days' => env('ANALYTICS_DASHBOARD_DAYS', 30),
    'anonymize_ip' => env('ANALYTICS_ANONYMIZE_IP', true),
    'ignore_paths' => [
        '/admin',
        '/analytics/collect',
        '/up',
    ],
];
