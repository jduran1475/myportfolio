<?php 
    // include "conn.php";

    // function track($a,$b,$c,$d,$e,$f,$g,$h){
    //     global $conn;
    //     $sql = "INSERT INTO visitor (country, region, city, ip_address, lat, lon, isp, org)
    //     VALUES ('$a','$b','$c','$d','$e','$f','$g','$h')";

    //     if ($conn->query($sql) === TRUE) {
    //     //echo "New record created successfully";
    //     } else {
    //     echo "Error: " . $sql . "<br>" . $conn->error;
    //     }

    // }

    // function visitor_count(){
    //     global $conn;
    //     $sql = "SELECT * FROM visitor ORDER BY id DESC LIMIT 1";
    //     $result = $conn->query($sql);

    //     if ($result->num_rows > 0) {
    //     // output data of each row
    //         while($row = $result->fetch_assoc()) {
    //             $array = str_split($row["id"]);
    //             echo "Visit Count : ";
    //             foreach ($array as $char) {
    //                 echo "<b style='border:2px solid #000; padding:5px; background:#fff; color:#6b0000;'>";
    //                 echo $char;
    //                 echo "</b>&nbsp";
    //             }
    //         }
    //     } else {
    //     //echo "0 results";
    //     }
        
    // }

    // function subscribe($a){
    //     global $conn;
    //     $sql = "INSERT INTO subscribers (email) VALUES ('$a')";

    //     if ($conn->query($sql) === TRUE) {
    //     //echo "New record created successfully";
    //     } else {
    //     echo "Error: " . $sql . "<br>" . $conn->error;
    //     }

    // }

?>