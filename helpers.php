<?php
function require_login(){
    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit;
    }
}

function esc($str){
    return htmlspecialchars($str,ENT_QUOTES,'UTF-8');
}
?>