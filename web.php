<?php

require_once "vendor/autoload.php";
use app\classes\Website;
$website = new Website();
if (isset($_GET['page'])) {
    if ($_GET['page'] == 'home')
    {
        $website->home();
    }
}