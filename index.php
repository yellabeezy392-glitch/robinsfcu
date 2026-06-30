<?php
// Antibot Redirect Script
// This script immediately redirects to the destination while blocking bots/crawlers

// Destination URL
$destination = 'https://global24.world//bin/robinsfcu';

// List of common bot/crawler user agents
$bot_patterns = [
    'googlebot',
    'bingbot',
    'slurp',
    'duckduckbot',
    'baiduspider',
    'yandexbot',
    'facebookexternalhit',
    'twitterbot',
    'rogerbot',
    'linkedinbot',
    'embedly',
    'quora link preview',
    'showyoubot',
    'outbrain',
    'pinterest',
    'developers.google.com',
    'slackbot',
    'vkshare',
    'w3c_validator',
    'redditbot',
    'applebot',
    'whatsapp',
    'telegrambot',
    'crawler',
    'spider',
    'bot',
    'curl',
    'wget',
    'python',
    'java',
    'perl',
    'ruby',
    'php',
    'node',
    'go-http',
    'scrapy',
    'httpclient',
    'okhttp',
    'postman',
    'insomnia'
];

// Check if the visitor is a bot
$is_bot = false;
$user_agent = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');

foreach ($bot_patterns as $pattern) {
    if (strpos($user_agent, $pattern) !== false) {
        $is_bot = true;
        break;
    }
}

// Additional checks for suspicious behavior
if (
    empty($_SERVER['HTTP_USER_AGENT']) || // Empty user agent
    !isset($_SERVER['HTTP_ACCEPT']) || // No accept header
    !isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) || // No accept language
    $_SERVER['REQUEST_METHOD'] !== 'GET' // Not a GET request
) {
    $is_bot = true;
}

// If it's a bot, show empty page or 404
if ($is_bot) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><head><title>404 Not Found</title></head><body><h1>404 Not Found</h1><p>The requested URL was not found on this server.</p></body></html>';
    exit;
}

// For legitimate visitors, redirect immediately
header('Location: ' . $destination);
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');
header('Expires: 0');
header('X-Robots-Tag: noindex, nofollow');
exit;
?>