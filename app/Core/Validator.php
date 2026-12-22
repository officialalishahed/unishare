<?php
declare(strict_types=1);

final class Validator {
    public static function register(array $in): array {
        $errors = [];
        $name  = trim((string)($in['full_name'] ?? ''));
        $uni   = trim((string)($in['university'] ?? ''));
        $dept  = trim((string)($in['department'] ?? ''));
        $email = filter_var(trim((string)($in['email'] ?? '')), FILTER_VALIDATE_EMAIL);
        $pass  = (string)($in['password'] ?? '');

        if ($name === '' || mb_strlen($name) > 120) $errors['full_name'] = 'Full name is required.';
        if ($uni === '' || mb_strlen($uni) > 150)  $errors['university'] = 'University is required.';
        if ($dept === '' || mb_strlen($dept) > 100) $errors['department'] = 'Department is required.';
        if (!$email) $errors['email'] = 'Valid email is required.';
        if (strlen($pass) < 6) $errors['password'] = 'Password must be at least 6 characters.';

        return [$errors, compact('name', 'uni', 'dept', 'email', 'pass')];
    }

    public static function listing(array $in): array {
        $errors = [];
        $title = trim((string)($in['title'] ?? ''));
        $category = trim((string)($in['category'] ?? ''));
        $type = (string)($in['type'] ?? '');
        $condition = (string)($in['condition_state'] ?? 'Used');
        $description = trim((string)($in['description'] ?? ''));
        $price = (float)($in['price'] ?? 0);
        $rentalRate = (float)($in['rental_rate'] ?? 0);

        $allowedTypes = ['Donate', 'Rent', 'Sell'];
        $allowedCond  = ['New', 'Like New', 'Used'];
        $allowedUnits = ['day', 'week', 'semester'];
        $allowedEmojis = ['📦', '📚', '💻', '🧮', '🧪', '📝', '🔌', '✏️'];

        if ($title === '' || mb_strlen($title) > 160) $errors['title'] = 'Title is required.';
        if ($category === '') $errors['category'] = 'Category is required.';
        if (!in_array($type, $allowedTypes, true)) $errors['type'] = 'Type must be Donate, Rent, or Sell.';
        if (!in_array($condition, $allowedCond, true)) $errors['condition_state'] = 'Invalid condition.';
        if ($description === '') $errors['description'] = 'Description is required.';
        if ($type === 'Sell' && $price <= 0) $errors['price'] = 'Price must be greater than 0.';
        if ($type === 'Rent' && $rentalRate <= 0) $errors['rental_rate'] = 'Rental rate must be greater than 0.';

        $emoji = (string)($in['emoji'] ?? '📦');
        if (!in_array($emoji, $allowedEmojis, true)) $emoji = '📦';

        return [$errors, [
            'title' => $title,
            'category' => $category,
            'type' => $type,
            'condition_state' => $condition,
            'price' => $type === 'Sell' ? $price : 0.0,
            'rental_rate' => $type === 'Rent' ? $rentalRate : 0.0,
            'rental_unit' => in_array($in['rental_unit'] ?? 'day', $allowedUnits, true) ? $in['rental_unit'] : 'day',
            'deposit' => max(0.0, (float)($in['deposit'] ?? 0)),
            'emoji' => $emoji,
            'description' => $description,
            'contact_phone' => trim((string)($in['contact_phone'] ?? '')),
            'contact_teams' => trim((string)($in['contact_teams'] ?? '')),
        ]];
    }
}
