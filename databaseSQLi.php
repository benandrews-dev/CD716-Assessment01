<?php
//put the css here too
echo     "<html><head><link rel='stylesheet' href='style.css'></head><body>";

//find out which query has been selected
if (isset($_POST['submit'])) {
    
    //show the html page again    
    if ($_POST['qry']=='sql020101'){
        $sql020101="SELECT *
            FROM tCust c
            INNER JOIN tReceipt r
            ON c.custID = r.customerID
            ORDER BY r.receiptDate DESC;";
        runSQL($sql020101);
    } else if ($_POST['qry']=='sql020102'){
        $sql020102="SELECT * 
            FROM tCust
            WHERE custID 
            NOT IN (
                SELECT customerID 
                FROM tReceipt
            );";
        runSQL($sql020102);
    }

    //show the html page again
    runSQL($_POST['qry']);    
}        

function runSQL($txt){
    
    //connection variables - you'll need to change these to match YOUR own database
    //also the queries will need to change, to match YOUR database
    //because this page is on this server
    $servername = "brighton";
    //need to have a specific user (add in User Mgr from MySQL in dashboard)
    $username = "ba751_testuser01";
    //need to have a database of this name
    $password = ")vl90wcSEtv9";  //shouldn't really be in plain text
    $db="ba751_cd716_supermarket_v02";     

    $mysqli = new mysqli($servername,$username,$password,$db);
    
    // check connection 
    if ($mysqli->connect_errno) {
        printf("Connect failed why oh why: %s\n", $mysqli->connect_error);
        exit();
    }

    if ($result = $mysqli->query($txt)) {
        printf("SQL Text: $txt");
        echo "<br/>";
        $noFields= $result->field_count;
        $noRows= $result->num_rows;
        printf("Result set has %d field(s).\n", $noFields);
        echo "<br/>";
        printf("Result set has %d row(s).\n",$noRows);
        echo "<br/>";
        
        /* Get field titles for all columns */
        $finfo = $result->fetch_fields();
        //start the table
      
        echo "<table>";
        echo "<tr>";
        foreach ($finfo as $val) {
            echo "<th>";
            printf("%s \n", $val->name);
            echo "</th>";
        }
        echo "</tr>";

        //now get each field from the row            
        while ($row = $result->fetch_array())  {
            echo "<tr>"; 
            //now get each fields out of that row
            //notice - noFields was set earlier
            for($i = 0; $i < $noFields; $i++){
                echo "<td>";
                echo $row[$i];
                echo "</td>";
            }
            echo "</tr>";
        }    

         echo "</table>";
        // free result set
       $result->free();
    }

    //close connection
    $mysqli->close();
}
 
echo "</body></html>";
?>
