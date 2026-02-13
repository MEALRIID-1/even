<?php
// session_start();
try{
    $bdd= new PDO('mysql:host=localhost;dbname=event','root','');
}
catch(Exception $e)
{
    die('erreur :' .$e->getMessage());
}
?>