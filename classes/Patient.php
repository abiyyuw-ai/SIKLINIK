<?php
require_once __DIR__ . '/User.php';

class Patient extends User {
    private string $nik;
    private string $address;
    private int $age;

    public function __construct(int $id, string $name, string $username, string $nik = '', string $address = '', int $age = 0) {
        parent::__construct($id, $name, $username, 'patient');
        $this->nik = $nik;
        $this->address = $address;
        $this->age = $age;
    }

    public function getNik(): string { return $this->nik; }
    public function getAddress(): string { return $this->address; }
    public function getAge(): int { return $this->age; }
    public function getDashboardPath(): string { return 'patient_dashboard.php'; }
}
