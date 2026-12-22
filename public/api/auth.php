<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/bootstrap.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];
$users  = new UserModel();

if ($method === 'GET' && $action === 'me') {
    $uid  = Auth::userId();
    $user = $uid ? $users->findById($uid) : null;
    send_json(200, ['ok' => true, 'user' => $user, 'csrf' => Csrf::token()]);
}

$body = json_decode(file_get_contents('php://input') ?: '', true) ?: $_POST;

if ($method === 'POST' && $action === 'register') {
    [$errors, $data] = Validator::register($body);
    if ($errors) send_json(422, ['ok' => false, 'errors' => $errors]);
    if ($users->findByEmail($data['email'])) send_json(409, ['ok' => false, 'error' => 'Email already registered.']);

    $id   = $users->create($data);
    $user = $users->findById($id);
    Auth::loginUser($user, false);
    send_json(201, ['ok' => true, 'user' => $user, 'csrf' => Csrf::token()]);
}

if ($method === 'POST' && $action === 'login') {
    $email    = trim((string)($body['email'] ?? ''));
    $pass     = (string)($body['password'] ?? '');
    $remember = !empty($body['remember']);

    $row = $users->findByEmail($email);
    if (!$row || !password_verify($pass, $row['password_hash'])) {
        send_json(401, ['ok' => false, 'error' => 'Invalid email or password.']);
    }
    Auth::loginUser($row, $remember);
    send_json(200, ['ok' => true, 'user' => $users->findById((int)$row['id']), 'csrf' => Csrf::token()]);
}

if ($method === 'POST' && $action === 'logout') {
    Auth::logout();
    send_json(200, ['ok' => true, 'csrf' => Csrf::token()]);
}

send_json(400, ['ok' => false, 'error' => 'Invalid auth action.']);
