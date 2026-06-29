<?php

class Plane extends Vehicle
{
    public function __construct($vehicleType = "plane", $engineState = false, $fuel = 100, $speed = 0, $delta_fuel = 1, $delta_speed = 1)
    {
        parent::__construct($vehicleType, $engineState, $fuel, $speed, $delta_fuel, $delta_speed);
    }
}