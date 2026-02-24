<?php
declare(strict_types=1);
require_once __DIR__ . '/lib/http.php';
handle_preflight();
require_method('GET');
json_success(['message' => 'Metro Trip Planner API is running']);
