<?php
declare(strict_types=1);

namespace App\Infra;

use App\Domain\Passage;
use App\Domain\PassageRepository;
use PDO;

final class SqlitePassageRepository implements PassageRepository
{
    private PDO $conn;

    public function __construct(PDO $pdo)
    {
        $this->conn = $pdo;
        $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /** @return Passage[] */
    public function all(): array
    {
        $stmt = $this->conn->query("SELECT * FROM passages ORDER BY id DESC");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => $this->hydrate($row), $data);
    }

    public function find(int $id): ?Passage
    {
        $stmt = $this->conn->prepare("SELECT * FROM passages WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? $this->hydrate($row) : null;
    }

    public function create(Passage $p): Passage
    {
        $stmt = $this->conn->prepare("
            INSERT INTO passages (plate, vehicle_type, entry_at, exit_at, amount)
            VALUES (:plate, :vehicle_type, :entry_at, :exit_at, :amount)
        ");

        $stmt->execute([
            'plate'        => $p->plate(),
            'vehicle_type' => $p->vehicleType(),
            'entry_at'     => $p->entryAt(),
            'exit_at'      => $p->exitAt(),
            'amount'       => $p->amount(),
        ]);

        return new Passage(
            id: (int) $this->conn->lastInsertId(),
            plate: $p->plate(),
            vehicleType: $p->vehicleType(),
            entryAt: $p->entryAt(),
            exitAt: $p->exitAt(),
            amount: $p->amount()
        );
    }

    public function update(Passage $p): void
    {
        $stmt = $this->conn->prepare("
            UPDATE passages 
            SET plate = :plate,
                vehicle_type = :vehicle_type,
                entry_at = :entry_at,
                exit_at = :exit_at,
                amount = :amount
            WHERE id = :id
        ");

        $stmt->execute([
            'plate'        => $p->plate(),
            'vehicle_type' => $p->vehicleType(),
            'entry_at'     => $p->entryAt(),
            'exit_at'      => $p->exitAt(),
            'amount'       => $p->amount(),
            'id'           => $p->id(),
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->conn->prepare("DELETE FROM passages WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    private function hydrate(array $row): Passage
    {
        return new Passage(
            id: (int) $row['id'],
            plate: $row['plate'],
            vehicleType: $row['vehicle_type'],
            entryAt: $row['entry_at'],
            exitAt: $row['exit_at'],
            amount: (float) $row['amount']
        );
    }
}
