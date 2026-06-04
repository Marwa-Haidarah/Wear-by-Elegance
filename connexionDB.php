<?php
//la connection avec la bd
function connecttobd(){
    try {
        $cnx = new PDO("mysql:host=localhost;dbname=moroccocraft;charset=utf8", "root", "");
        
        $cnx->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        return $cnx;
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}
?>