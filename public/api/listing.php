<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) send_json(400, ['ok' => false, 'error' => 'Invalid ID.']);

$model  = new ListingModel();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $item = $model->findById($id);
    if (!$item) send_json(404, ['ok' => false, 'error' => 'Listing not found.']);
    send_json(200, ['ok' => true, 'data' => $item, 'csrf' => Csrf::token()]);
}

$uid = Auth::userId();
if (!$uid) send_json(401, ['ok' => false, 'error' => 'Authentication required.']);

$body = json_decode(file_get_contents('php://input') ?: '', true) ?: $_POST;
if (!Csrf::verify($body['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
    send_json(403, ['ok' => false, 'error' => 'Invalid CSRF token.']);
}

if ($method === 'PATCH') {
    $allowedAvail = ['Available', 'Unavailable', 'Sold'];
    $fields = [];
    if (isset($body['availability'])) {
        if (!in_array($body['availability'], $allowedAvail, true)) send_json(422, ['ok' => false, 'error' => 'Invalid availability.']);
        $fields['availability'] = $body['availability'];
    }
    if (isset($body['title'])) $fields['title'] = trim((string)$body['title']);
    if (isset($body['description'])) $fields['description'] = trim((string)$body['description']);
    if (isset($body['condition_state'])) $fields['condition_state'] = (string)$body['condition_state'];
    if (isset($body['price'])) $fields['price'] = (float)$body['price'];
    if (isset($body['rental_rate'])) $fields['rental_rate'] = (float)$body['rental_rate'];

    if (!$model->updateOwned($id, $uid, $fields)) send_json(403, ['ok' => false, 'error' => 'Forbidden or not found.']);
    send_json(200, ['ok' => true]);
}

if ($method === 'DELETE') {
    if (!$model->deleteOwned($id, $uid)) send_json(403, ['ok' => false, 'error' => 'Forbidden or not found.']);
    send_json(200, ['ok' => true]);
}

send_json(405, ['ok' => false, 'error' => 'Method not allowed.']);
