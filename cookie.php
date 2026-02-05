<?php
    $cookie_name="name";
    $cookie_value="Nitesh";

    setcookie($cookie_name, $cookie_value, time() + (86400*30), "/"); //86400(24*60*60)= 1 day

    if(!isset($_COOKIE[$cookie_name])){
        echo "Cookie named "". $cookie_name .""is not set!";
    }else{
        echo "Cookie" ".$cookie_name." "is set!<br>";
        echo "Value is:" . $_COOKIE[$cookie_name];
    }
?>