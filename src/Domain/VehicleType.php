<?php
namespace App\Domain;

class VehicleType
{
    const CAR     = "car";
    const MOTO    = "motorcycle";
    const TRUCK   = "truck";
    const BUS     = "bus";

    public static function all()
    {
        return [
            self::CAR,
            self::MOTO,
            self::TRUCK,
            self::BUS
        ];
    }
}
