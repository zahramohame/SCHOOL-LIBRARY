<?php
session_start();
require_once __DIR__ . '/../data/books.php';

function getLang(){
    if(isset($_GET['lang'])){
        $lang = $_GET['lang'] === 'ar' ? 'ar' : 'en';
        $_SESSION['lang'] = $lang;
        $uri = strtok($_SERVER['REQUEST_URI'], '?');
        header('Location: ' . $uri);
        exit;
    }
    return isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en';
}

function t($en, $ar){
    return getLang() === 'ar' ? $ar : $en;
}

function url($path){
    return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/' . ltrim($path, '/');
}
