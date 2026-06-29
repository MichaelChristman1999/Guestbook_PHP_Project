<?php

class Vehicle
{

    private $vehicleType;
    private $engineState;
    private $fuel;
    private $speed;

    private $delta_fuel;
    private $delta_speed;

    function __construct($vehicleType='unknown', $engineState=false,$fuel=100,$speed=0,$delta_fuel=1,$delta_speed=1)
    {
        $this->init($vehicleType, $engineState, $fuel, $speed, $delta_fuel, $delta_speed);
    }

    function init($vehicleType, $engineState, $fuel, $speed, $delta_fuel, $delta_speed){
    $this->setVehicleType($vehicleType);
        $this->setEngineState($engineState);
        $this->setFuel($fuel);
        $this->setSpeed($speed);
        $this->setDeltaFuel($delta_fuel);
        $this->setDeltaSpeed($delta_speed);
    }

    public function startEngine(){
        if($this->getFuel() <=0) {
            echo "No fuel. Cannot start engine.";
            return;
        }
        if($this->getEngineState()) {
            echo "Engine is already ON.";
        }

            $this->setEngineState(true);
            echo "Engine is ON";
    }

    public function stopEngine(){
        if($this->getSpeed() > 0){
            echo "Vehicle is still in motion.";
            return;
        }

        if(!$this->getEngineState()){
            $this->setSpeed(0);
            $this->setEngineState(false);
            echo "Engine is OFF";
            return;
        }
        echo "Engine is already OFF";
    }

    public function accelerate(){
        if($this->getEngineState()){
            echo "Please turn on the engine first!";
            return;
        }
        if($this->getFuel()>0){
            $this->fuel -= $this->delta_fuel;
            $this->speed += $this->delta_speed;
            echo "Accelerating...increasing speed.";
            return;
        }
        $this->setFuel(0);
        $this->setSpeed(0);
        $this->setEngineState(false);
        echo "Run out of fuel.";
    }

    public function braking(){
        if(!$this->getEngineState()){
            echo "Breaking...Engine is off.";
            return;
        }
        if(!$this->getSpeed()<=0){
            echo "Vehicle is already stopped.";
            return;
        }

        $this->speed -= $this->delta_speed;

        if($this->getSpeed() < 0){
            $this->setSpeed(0);
        }

        echo "Braking...reducing speed.";
    }

    public function showInfo(){
        echo "<p>Vehicle Type: ".$this->getVehicleType()."</p>";
        echo "<p>Engine State: ".$this->getEngineState()."</p>";
        echo "<p>Fuel Level: ".$this->getFuel()."% </p>";
        echo "<p>Current Speed: ".$this->getSpeed()."</p>";
    }

    public function showEngineState(){
        if($this->getEngineState()) {
            return "ON";
        }else{

        }
    }

    public function getVehicleType() {
        return $this->vehicleType;
    }

    public function setVehicleType($vehicleType)
    {
        $this->vehicleType = $vehicleType;
    }

    /**
     * @return mixed
     */
    public function getEngineState()
    {
        return $this->engineState;
    }

    /**
     * @param mixed $engineState
     */
    public function setEngineState($engineState)
    {
        $this->engineState = $engineState;
    }

    /**
     * @return mixed
     */
    public function getFuel()
    {
        return $this->fuel;
    }

    /**
     * @param mixed $fuel
     */
    public function setFuel($fuel)
    {
        $this->fuel = $fuel;
    }

    /**
     * @return mixed
     */
    public function getSpeed()
    {
        return $this->speed;
    }

    /**
     * @param mixed $speed
     */
    public function setSpeed($speed)
    {
        $this->speed = $speed;
    }

    /**
     * @return mixed
     */
    public function getDeltaFuel()
    {
        return $this->delta_fuel;
    }

    /**
     * @param mixed $delta_fuel
     */
    public function setDeltaFuel($delta_fuel)
    {
        $this->delta_fuel = $delta_fuel;
    }

    /**
     * @return mixed
     */
    public function getDeltaSpeed()
    {
        return $this->delta_speed;
    }

    /**
     * @param mixed $delta_speed
     */
    public function setDeltaSpeed($delta_speed)
    {
        $this->delta_speed = $delta_speed;
    }


}