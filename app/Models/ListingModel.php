<?php
declare(strict_types=1);

final class ListingModel extends BaseModel {
    public function search(array $f): array {
        $sql = 'SELECT l.*, u.full_name AS owner_name, u.university, u.department
                FROM listings l JOIN users u ON u.id = l.owner_id WHERE 1=1';
        $params = [];

        if (!empty($f['mine_owner_id'])) {
            $sql .= ' AND l.owner_id = ?';
            $params[] = (int)$f['mine_owner_id'];
        }
        if (!empty($f['type'])) {
            $sql .= ' AND l.type = ?';
            $params[] = $f['type'];
        }
        if (!empty($f['category'])) {
            $sql .= ' AND l.category = ?';
            $params[] = $f['category'];
        }
        if (!empty($f['condition'])) {
            $sql .= ' AND l.condition_state = ?';
            $params[] = $f['condition'];
        }
        if (!empty($f['search'])) {
            $sql .= ' AND (l.title LIKE ? OR l.description LIKE ? OR l.category LIKE ?)';
            $q = '%' . $f['search'] . '%';
            $params[] = $q; $params[] = $q; $params[] = $q;
        }

        $sort = $f['sort'] ?? 'newest';
        if ($sort === 'price-low') $sql .= ' ORDER BY COALESCE(NULLIF(l.price,0), NULLIF(l.rental_rate,0), 0) ASC, l.id DESC';
        elseif ($sort === 'price-high') $sql .= ' ORDER BY COALESCE(NULLIF(l.price,0), NULLIF(l.rental_rate,0), 0) DESC, l.id DESC';
        else $sql .= ' ORDER BY l.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            'SELECT l.*, u.full_name AS owner_name, u.email AS owner_email, u.university, u.department
             FROM listings l JOIN users u ON u.id = l.owner_id WHERE l.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(int $ownerId, array $d): int {
        $stmt = $this->db->prepare(
            'INSERT INTO listings (owner_id, title, category, type, condition_state, price, rental_rate, rental_unit, deposit, emoji, description, contact_phone, contact_teams, date_posted)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURDATE())'
        );
        $stmt->execute([
            $ownerId, $d['title'], $d['category'], $d['type'], $d['condition_state'],
            $d['price'], $d['rental_rate'], $d['rental_unit'], $d['deposit'],
            $d['emoji'], $d['description'], $d['contact_phone'], $d['contact_teams']
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function updateOwned(int $id, int $ownerId, array $fields): bool {
        $check = $this->db->prepare('SELECT owner_id FROM listings WHERE id = ? LIMIT 1');
        $check->execute([$id]);
        $row = $check->fetch();
        if (!$row || (int)$row['owner_id'] !== $ownerId) return false;

        $sets = [];
        $params = [];
        foreach (['title', 'description', 'condition_state', 'availability', 'price', 'rental_rate'] as $col) {
            if (array_key_exists($col, $fields)) {
                $sets[] = "{$col} = ?";
                $params[] = $fields[$col];
            }
        }
        if (!$sets) return true;
        $params[] = $id;
        $this->db->prepare('UPDATE listings SET ' . implode(', ', $sets) . ' WHERE id = ?')->execute($params);
        return true;
    }

    public function deleteOwned(int $id, int $ownerId): bool {
        $stmt = $this->db->prepare('DELETE FROM listings WHERE id = ? AND owner_id = ?');
        $stmt->execute([$id, $ownerId]);
        return $stmt->rowCount() > 0;
    }
}
