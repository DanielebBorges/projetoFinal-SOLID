<?php
namespace App\Domain;

class Passage
{
    private $id;
    private $plate;
    private $vehicleType;
    private $entryAt;
    private $exitAt;
    private $amount;

    public function __construct($id, $plate, $vehicleType, $entryAt, $exitAt, $amount)
    {
        $this->id = $id;
        $this->plate = $plate;
        $this->vehicleType = $vehicleType;
        $this->entryAt = $entryAt;
        $this->exitAt = $exitAt;
        $this->amount = $amount;
    }

    public function id() { return $this->id; }
    public function plate() { return $this->plate; }
    public function vehicleType() { return $this->vehicleType; }
    public function entryAt() { return $this->entryAt; }
    public function exitAt() { return $this->exitAt; }
    public function amount() { return $this->amount; }
}
