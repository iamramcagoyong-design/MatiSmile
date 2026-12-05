<?php
class Service extends Model {
    public static function forClinic(int $clinicId): array { return self::rows('SELECT * FROM services WHERE clinic_id = ? ORDER BY name', [$clinicId]); }
    public static function find(int $id, int $clinicId): ?array { return self::row('SELECT * FROM services WHERE id = ? AND clinic_id = ?', [$id, $clinicId]); }
    public static function save(int $clinicId, string $name, float $price, int $minutes, int $id = 0): void {
        if ($id) self::q('UPDATE services SET name=?, price=?, duration_minutes=? WHERE id=? AND clinic_id=?', [$name, $price, $minutes, $id, $clinicId]);
        else self::q('INSERT INTO services (clinic_id, name, price, duration_minutes) VALUES (?,?,?,?)', [$clinicId, $name, $price, $minutes]);
    }
    public static function delete(int $id, int $clinicId): void { self::q('DELETE FROM services WHERE id = ? AND clinic_id = ?', [$id, $clinicId]); }
}
