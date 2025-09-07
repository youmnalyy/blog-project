<?php

require_once "config/db.php";
require_once "core/functions.php";
require_once "core/validations.php";
require_once "./views/layouts/header.php";

$page = isset($_GET['page']) ? $_GET['page'] : "home";


showMessages();

switch($page){
    case "/":
    case"home" :
        include"./views/home.php";
        break;   
    case"about-us" :
        include"./views/about.php";
        break; 
    case"register" :
        include"./views/auth/register.php";
        break;
    case"login" :
        include"./views/auth/login.php";
        break;
    case"sign-up" :
        include"./controllers/auth/RegisterController.php";
        break;
    case"logout" :
        include"./controllers/auth/LogoutController.php";
        break;
    case"login-controller" :
        include"./controllers/auth/LoginController.php";
        break;                          
        default:
        include"./views/404_not_found.php";   
}




require_once "./views/layouts/footer.php";
     
      
    
   

