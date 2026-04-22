<?php
session_start();
//Keamanan
if(!isset($_SESSION['initiated'])){
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}
?>