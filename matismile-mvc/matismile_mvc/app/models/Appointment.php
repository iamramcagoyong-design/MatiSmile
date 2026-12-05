<?php
class Appointment extends Model {
    const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    public static function owned(int $id, int $userId): ?array { return self::row('SELECT * FROM appointments WHERE id = ? AND user_id = ?', [$id, $userId]); }
    public static function setStatus(int $id, string $status): void {
        if (in_array($status, self::STATUSES, true)) self::q('UPDATE appointments SET status = ? WHERE id = ?', [$status, $id]);
    }
    public static function countPending(): int { return (int)self::val("SELECT COUNT(*) FROM appointments WHERE status = 'pending'"); }

    // Creates the appointment and its unpaid reservation-fee payment together.
    public static function create(int $userId, int $clinicId, array $service, string $date, string $time, float $fee): int {
        $db = self::db();
        $db->beginTransaction();
        self::q('INSERT INTO appointments (user_id, clinic_id, service_id, appointment_date, appointment_time) VALUES (?,?,?,?,?)', [$userId, $clinicId, $service['id'], $date, $time]);
        $id = (int)$db->lastInsertId();
        self::q('INSERT INTO payments (appointment_id, amount) VALUES (?,?)', [$id, min($fee, (float)$service['price'])]);
        $db->commit();
        return $id;
    }

    public static function forUser(int $userId): array {
        return self::rows("SELECT a.*, c.name clinic, s.name service, p.status pstatus, p.amount,
            (SELECT COUNT(*) FROM reviews r WHERE r.user_id = a.user_id AND r.clinic_id = a.clinic_id) reviewed
            FROM appointments a JOIN clinics c ON c.id = a.clinic_id JOIN services s ON s.id = a.service_id
            LEFT JOIN payments p ON p.appointment_id = a.id WHERE a.user_id = ?
            ORDER BY a.appointment_date DESC, a.appointment_time DESC", [$userId]);
    }
    public static function upcoming(int $userId): array {
        return self::rows("SELECT a.appointment_date, a.appointment_time, c.name clinic, s.name service, a.status FROM appointments a
            JOIN clinics c ON c.id = a.clinic_id JOIN services s ON s.id = a.service_id
            WHERE a.user_id = ? AND a.appointment_date >= CURDATE() AND a.status IN ('pending','confirmed')
            ORDER BY a.appointment_date, a.appointment_time LIMIT 3", [$userId]);
    }
    public static function all(): array {
        return self::rows("SELECT a.*, u.name uname, u.phone uphone, c.name clinic, s.name service, p.status pstatus FROM appointments a
            JOIN users u ON u.id = a.user_id JOIN clinics c ON c.id = a.clinic_id JOIN services s ON s.id = a.service_id
            LEFT JOIN payments p ON p.appointment_id = a.id ORDER BY a.appointment_date DESC, a.appointment_time DESC");
    }

    // Open "HH:MM" start times for a clinic, service, and date.
    public static function availableSlots(int $clinicId, int $serviceId, string $date): array {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if (!$d || $d->format('Y-m-d') !== $date || $date < date('Y-m-d')) return [];
        $clinic = Clinic::find($clinicId);
        $svc = Service::find($serviceId, $clinicId);
        if (!$clinic || !$svc) return [];
        $taken = array_column(self::rows("SELECT TIME_FORMAT(appointment_time, '%H:%i') t FROM appointments
            WHERE clinic_id = ? AND appointment_date = ? AND status IN ('pending','confirmed')", [$clinicId, $date]), 't');
        $step = max(15, (int)$svc['duration_minutes']) * 60;
        $at = strtotime("$date {$clinic['opening_time']}");
        $end = strtotime("$date {$clinic['closing_time']}");
        $out = [];
        for (; $at + $step <= $end; $at += $step) {
            if ($at > time() && !in_array(date('H:i', $at), $taken, true)) $out[] = date('H:i', $at);
        }
        return $out;
    }
}
