<?php

$password = "Test123!";

if(strlen($password) < 8){
    echo "faible";
}

elseif(preg_match("/^(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%]).{10,}$/", $password)){
    echo "fort";
}

elseif(preg_match("/^(?=.*[0-9]).{8,}$/", $password)){
    echo "moyen";
}

?>
