<?php

session_start();
date_default_timezone_set("Asia/Taipei");


class DB{
    protected $dsn=""







    function q($sql){
        return $this->$pdo->query($sql)->fetchAll();
    }
}


function to($url){
    header("location".$url);
}

function dd($array){
    echo "<pre>";
    print_r($array);

}