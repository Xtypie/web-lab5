<?php
class Registration {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    public function add($name, $age, $course, $need_certificate, $payment_method) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO registrations (name, age, course, need_certificate, payment_method) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$name, $age, $course, $need_certificate, $payment_method]);
    }
    public function getAll($ageFilter = null) {
        $sql = "SELECT * FROM registrations";
        $params = [];
        if ($ageFilter !== null) {
            $sql .= " WHERE age > ?";
            $params[] = $ageFilter;
        }
        $sql .= " ORDER BY created_at DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    public function getCount() {
        return $this->pdo->query("SELECT COUNT(*) FROM registrations")->fetchColumn();
    }
    public function getCountByAge($age) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM registrations WHERE age > ?");
        $stmt->execute([$age]);
        return $stmt->fetchColumn();
    }
}