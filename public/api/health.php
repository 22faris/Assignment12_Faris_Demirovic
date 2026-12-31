<?php
declare(strict_types=1);

header('Content-Type: application/json');
header('Cache-Control: no-store');
echo json_encode([
    'status' => 'ok',
    'commit' => getenv('RENDER_GIT_COMMIT') ?: (getenv('RAILWAY_GIT_COMMIT_SHA') ?: 'local'),
]);
