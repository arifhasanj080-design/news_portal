<?php

function view($fileName,$data = [],$print = true)
{
    $view = "View Not Found";
    $filepath = "views/".$fileName.".php";
    if ($filepath)
    {
        ob_start();
        extract($data);
        include $filepath;
        $view =ob_get_clean();
    }
    if ($print)
    {
        print $view;
    }
}
