<?php

class Boat extends Vehicle
{
    public function __construct($vehicleType = "boat", $engineState = false, $fuel = 100, $speed = 0, $delta_fuel = 10, $delta_speed = 2)
    {
        parent::__construct($vehicleType, $engineState, $fuel, $speed, $delta_fuel, $delta_speed);
    }

    public function showInfo(){
        parent::showInfo();
    }

}