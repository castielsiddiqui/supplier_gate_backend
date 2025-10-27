<?php

    $dbhost = 'localhost';
    $dbuser = 'cafeadmi_user';
    $dbpass = 'R6qfXO],2UI$';

    $conn = mysqli_connect($dbhost, $dbuser, $dbpass, "cafeadmi_backend");
    // Check connection
    if (!$conn)
    {
        echo "Failed to connect to white tragon.". mysqli_connect_error();
    }
    else
    {
        //echo "connected.";
    }
    
?>