<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "doan";
    
    try{
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        // Check connection
        if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
        }
        $us=$_GET['username'];
        $pw=$_GET['password'];
        $sql = "SELECT uid FROM users WHERE username='".$us."' AND password='".$pw."'";
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
            setcookie("kdkuid", $row["uid"], time() + (86400 * 30), "/");
            echo $row["uid"];
        }
        } else {
        echo null;
        }
    }
    catch (Exception $e){
        echo null;
    }
    $conn->close();
?>
