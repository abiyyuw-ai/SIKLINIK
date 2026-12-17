<?php
require_once __DIR__ . '/QueueCategory.php';

class Queue {
    private PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }

    public function create(int $patientId, string $patientName, string $nik, string $address, int $age,
                           string $poli, QueueCategory $category, bool $offline = false): int {
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM queues WHERE queue_date = ? AND poli = ? AND category = ?");
        $stmt->execute([$today, $poli, $category->getCode()]);
        $number = (int)$stmt->fetchColumn() + 1;
        $prefix = $category->getCode() === 'UMUM' ? 'U' : ($category->getCode() === 'LANSIA' ? 'L' : 'H');
        $queueNo = $prefix . '-' . str_pad((string)$number, 3, '0', STR_PAD_LEFT);

        $insert = $this->db->prepare("INSERT INTO queues
            (patient_id, patient_name, nik, address, age, poli, category, queue_no, status, is_offline, queue_date, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, NOW())");
        $insert->execute([$patientId ?: null, $patientName, $nik, $address, $age, $poli,
            $category->getCode(), $queueNo, $offline ? 1 : 0, $today]);
        return (int)$this->db->lastInsertId();
    }

    public function getToday(?string $status = null): array {
        $sql = "SELECT * FROM queues WHERE queue_date = CURDATE()";
        $params = [];
        if ($status !== null) { $sql .= " AND status = ?"; $params[] = $status; }
        $sql .= " ORDER BY FIELD(status,'called','verified','pending','done'), created_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool {
        $allowed = ['verified', 'called', 'done', 'rejected'];
        if (!in_array($status, $allowed, true)) return false;
        $stmt = $this->db->prepare("UPDATE queues SET status = ?, updated_at = NOW() WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getPatientQueues(int $patientId): array {
        $stmt = $this->db->prepare("SELECT * FROM queues WHERE patient_id = ? ORDER BY created_at DESC LIMIT 20");
        $stmt->execute([$patientId]);
        return $stmt->fetchAll();
    }
}
