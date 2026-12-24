<?php
/**
 * Демонстрационный JSON-эндпоинт для примеров AJAX-действий в шапке XPopup.
 *
 * POST/GET параметры:
 *   user   — имя пользователя (по умолчанию demo)
 *   action — block | unblock | fail (по умолчанию block)
 *   delay  — задержка в миллисекундах (0..2000), чтобы было видно состояние загрузки
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$user = isset($_REQUEST['user']) ? (string) $_REQUEST['user'] : 'demo';
$action = isset($_REQUEST['action']) ? (string) $_REQUEST['action'] : 'block';
$delay = isset($_REQUEST['delay']) ? (int) $_REQUEST['delay'] : 350;
$delay = max(0, min(2000, $delay));

if ($delay > 0) {
    usleep($delay * 1000);
}

if ($action === 'fail') {
    http_response_code(503);
    echo json_encode([
        'ok' => false,
        'error' => 'Сервер временно недоступен. Попробуйте ещё раз.',
        'user' => $user,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'block') {
    echo json_encode([
        'ok' => true,
        'blocked' => true,
        'user' => $user,
        'title' => 'Разблокировать',
        'message' => 'Пользователь ' . $user . ' заблокирован',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'unblock') {
    echo json_encode([
        'ok' => true,
        'blocked' => false,
        'user' => $user,
        'title' => 'Заблокировать',
        'message' => 'Пользователь ' . $user . ' разблокирован',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(400);
echo json_encode([
    'ok' => false,
    'error' => 'Неизвестное действие: ' . $action,
], JSON_UNESCAPED_UNICODE);
