<?php


abstract class UtilityFunction
{
    function isAllowed(){
        if(!isset($_SESSION['user'])){
            header("Location: index.php");
        }
    }

    function getFooter(){
        ?>
        <footer>&copy;2020 Michael Christman</footer>
        <?php
    }

    abstract function showHeader();
    abstract function getTopNav();
}