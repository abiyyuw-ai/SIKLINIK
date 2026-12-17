<?php
abstract class QueueCategory {
    abstract public function getCode(): string;
    abstract public function getLabel(): string;
    abstract public function getPriority(): int;
}
class GeneralQueue extends QueueCategory {
    public function getCode(): string { return 'UMUM'; }
    public function getLabel(): string { return 'Umum'; }
    public function getPriority(): int { return 3; }
}
class PregnancyQueue extends QueueCategory {
    public function getCode(): string { return 'IBU_HAMIL'; }
    public function getLabel(): string { return 'Khusus Ibu Hamil'; }
    public function getPriority(): int { return 1; }
}
class ElderlyQueue extends QueueCategory {
    public function getCode(): string { return 'LANSIA'; }
    public function getLabel(): string { return 'Khusus Lansia'; }
    public function getPriority(): int { return 2; }
}
