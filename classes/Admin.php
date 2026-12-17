<?php
require_once __DIR__ . '/User.php';

class Admin extends User {
    public function __construct(int $id, string $name, string $username) {
        parent::__construct($id, $name, $username, 'admin');
    }

    public function getDashboardPath(): string { return 'admin_dashboard.php'; }
}
