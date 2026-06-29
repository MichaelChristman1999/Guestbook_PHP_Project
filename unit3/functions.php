<?php

$types = ["car", "boat", "plane"];
$vehicleObjects = ["car"=> new Car(), "boat"=> new Boat(), "plane"=> new Plane];

function showHeader(){
    ?>
    <header>
        <h1>Vehicles of the World</h1>
        <nav>
            <ul>
                <li><a href="<?= $_SERVER['PHP_SELF']?>?obj=car">Car</a></li>
                <li><a href="<?= $_SERVER['PHP_SELF']?>?obj=boat">Boat</a></li>
                <li><a href="<?= $_SERVER['PHP_SELF']?>?obj=plane">Plane</a></li>
                <li><a href="<?= $_SERVER['PHP_SELF']?>">Start Over</a></li>
            </ul>
        </nav>
    </header>
<?php
}

function startOver(){
    session_unset();
    session_destroy();
    echo "<h1>Pick A Vehicle Type Above</h1>";
}

function showInvalid(){
    echo "<h3 class='error-messages'>Invalid option</h3>";
}

function createObject($type){
    $obj = getObj($type);
    if(isset($_GET['action'])){
        processAction($obj);
    }

    $_SESSION[$type] = serialize($obj);
    $obj->showInfo();

    showActions($type);
}

function createCar(){
    $car = getObj('car');

    if(isset($_GET['action'])){
        processAction($car);
    }
    $_SESSION['car'] = serialize($car);
    $car->showInfo();

    showActions("car");
}

function createBoat(){
    $boat = getObj('boat');

    if(isset($_GET['action'])){
        processAction($boat);
    }
    $_SESSION['boat'] = serialize($boat);
    $boat->showInfo();

    showActions("boat");
}

function createPlane(){
    $plane = getObj('plane');

    if(isset($_GET['action'])){
        processAction($plane);
    }
    $_SESSION['plane'] = serialize($plane);
    $plane->showInfo();

    showActions("plane");
}

function getObj($type)
{
    global $vehicleObjects;
    if (isset($_SESSION[$type])) {
        return unserialize($_SESSION[$type]);
    }else{
        return $vehicleObjects[$type];
    }
}

function showActions($obj){
    ?>
<div class="actions"></div>
<ul><li><a href="<?=$_SERVER['PHP_SELF']?>?obj=<?=$obj?>&action=start">Start Engine</a></li>
    <li><a href="<?=$_SERVER['PHP_SELF']?>?obj=<?=$obj?>&action=stop">Stop Engine</a></li></ul>
    <li><a href="<?=$_SERVER['PHP_SELF']?>?obj=<?=$obj?>&action=accelerate">Accelerate</a></li>
    <li><a href="<?=$_SERVER['PHP_SELF']?>?obj=<?=$obj?>&action=brake">Brake</a></li>
    <?php
}

function processAction($obj){
    switch ($_GET['action']){
        case 'start': $obj->startEngine(); break;
        case 'stop': $obj->stopEngine(); break;
        case 'accelerate': $obj->accelerate(); break;
        case 'brake': $obj->braking(); break;
    }
}