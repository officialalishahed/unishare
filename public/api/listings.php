<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'];
$model  = new ListingModel();

if ($method === 'GET') {
    $filters = [
        'type'      => $_GET['type'] ?? '',
        'category'  => $_GET['category'] ?? '',
        'condition' => $_GET['condition'] ?? '',
        'search'    => $_GET['search'] ?? '',
        'sort'      => $_GET['sort'] ?? 'newest',
    ];
    if (!empty($_GET['mine'])) {
        $uid = Auth::userId();
        if (!$uid) send_json(401, ['ok' => false, 'error' => 'Login required.']);
        $filters['mine_owner_id'] = $uid;
    }
    send_json(200, ['ok' => true, 'data' => $model->search($filters), 'csrf' => Csrf::token()]);
}

if ($method === 'POST') {
    $uid = Auth::userId();
    if (!$uid) send_json(401, ['ok' => false, 'error' => 'Authentication required.']);

    $body = json_decode(file_get_contents('php://input') ?: '', true) ?: $_POST;
    if (!Csrf::verify($body['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        send_json(403, ['ok' => false, 'error' => 'Invalid CSRF token.']);
    }

    [$errors, $data] = Validator::listing($body);
    if ($errors) send_json(422, ['ok' => false, 'errors' => $errors]);

    $id = $model->create($uid, $data);
    send_json(201, ['ok' => true, 'id' => $id]);
}

send_json(405, ['ok' => false, 'error' => 'Method not allowed.']);
