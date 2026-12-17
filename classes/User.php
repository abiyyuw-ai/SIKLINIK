<?php
abstract class User {
    protected int $id;
    protected string $name;
    protected string $username;
    protected string $role;

    public function __construct(int $id, string $name, string $username, string $role) {
        $this->id = $id;
        $this->name = $name;
        $this->username = $username;
        $this->role = $role;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getUsername(): string { return $this->username; }
    public function getRole(): string { return $this->role; }

    abstract public function getDashboardPath(): string;
}
