<?php
class Clinic extends Model {
    public static function find(int $id): ?array { return self::row('SELECT * FROM clinics WHERE id = ?', [$id]); }
    public static function count(): int { return (int)self::val('SELECT COUNT(*) FROM clinics'); }
    public static function allWithServiceCount(): array {
        return self::rows('SELECT c.*, (SELECT COUNT(*) FROM services s WHERE s.clinic_id = c.id) svc FROM clinics c ORDER BY c.name');
    }
    public static function forMap(): array {
        $rows = self::rows("SELECT c.id, c.name, c.address, c.latitude, c.longitude, c.phone,
            TIME_FORMAT(c.opening_time, '%l:%i %p') opens, TIME_FORMAT(c.closing_time, '%l:%i %p') closes,
            (SELECT MIN(price) FROM services s WHERE s.clinic_id = c.id) from_price,
            (SELECT ROUND(AVG(rating), 1) FROM reviews r WHERE r.clinic_id = c.id) rating
            FROM clinics c ORDER BY c.name");
        foreach ($rows as &$r) {
            $r['id'] = (int)$r['id'];
            $r['latitude'] = (float)$r['latitude'];
            $r['longitude'] = (float)$r['longitude'];
            $r['from_price'] = $r['from_price'] !== null ? (float)$r['from_price'] : null;
            $r['rating'] = $r['rating'] !== null ? (float)$r['rating'] : null;
        }
        return $rows;
    }
    public static function save(array $c, int $id = 0): int {
        $v = [$c['name'], $c['address'], $c['latitude'], $c['longitude'], $c['phone'] ?: null, $c['opening_time'], $c['closing_time']];
        if ($id) {
            self::q('UPDATE clinics SET name=?, address=?, latitude=?, longitude=?, phone=?, opening_time=?, closing_time=? WHERE id=?', [...$v, $id]);
            return $id;
        }
        self::q('INSERT INTO clinics (name, address, latitude, longitude, phone, opening_time, closing_time) VALUES (?,?,?,?,?,?,?)', $v);
        return (int)self::db()->lastInsertId();
    }
    public static function delete(int $id): void { self::q('DELETE FROM clinics WHERE id = ?', [$id]); }
}
