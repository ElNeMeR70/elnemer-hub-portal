<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Cache-Control: public, max-age=300');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$catalog = json_decode(file_get_contents(__DIR__ . '/apps_catalog.json'), true) ?: ['apps' => []];
$apps = $catalog['apps'] ?? [];

$exclude = isset($_GET['exclude']) ? trim($_GET['exclude']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$liveOnly = !isset($_GET['live_only']) || $_GET['live_only'] !== '0';
$limit = isset($_GET['limit']) ? max(1, min(100, intval($_GET['limit']))) : 100;

$filtered = [];
foreach ($apps as $app) {
    if ($liveOnly && empty($app['is_live'])) continue;
    if ($exclude !== '' && (strcasecmp($app['bundle_id'], $exclude) === 0 || $app['aid'] === $exclude)) continue;
    if ($category !== '' && $category !== 'all' && strcasecmp($app['category'], $category) !== 0) continue;
    $filtered[] = $app;
}

if (isset($_GET['shuffle']) && $_GET['shuffle'] === '1') {
    shuffle($filtered);
}

$filtered = array_slice($filtered, 0, $limit);

echo json_encode([
    'ok' => true,
    'developer' => $catalog['developer'] ?? 'Nemer Digital Solutions',
    'portal_url' => 'https://apps.elnemer-ai.com',
    'total_live' => $catalog['live_apps'] ?? count($filtered),
    'count' => count($filtered),
    'apps' => $filtered,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
