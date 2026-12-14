<?php
//put the css here too
echo     "<html><head><link rel='stylesheet' href='style.css'></head><body>";

//find out which query has been selected
if (isset($_POST['submit'])) {
    
    //show the html page again    
    if ($_POST['qry']=='all customers'){
        $sql="SELECT * FROM tCust;";
        runSQL($sql);
    } else if ($_POST['qry']=='all receipts'){
        $sql="SELECT * FROM tReceipt;";
        runSQL($sql);
    } else if ($_POST['qry']=='all products'){
        $sql="SELECT * FROM tProduct;";
        runSQL($sql);
    } else if ($_POST['qry']=='all receipt lines'){
        $sql="SELECT * FROM tRecLine;";
        runSQL($sql);
    } else if ($_POST['qry']=='all departments'){
        $sql="SELECT * FROM tDepartment;";
        runSQL($sql);
    } else if ($_POST['qry']=='all receipts for a customer'){
        $custID = $_POST['custID'];
        $sql="SELECT * FROM tReceipt r WHERE r.customerID = $custID ORDER BY r.receiptDate DESC;";
        runSQL($sql);
    } else if ($_POST['qry']=='purchase history for a customer'){
        $custID = $_POST['custID2'];
        $sql="SELECT
            r.receiptDate
            , p.pName
            , rl.qty
            , rl.lineTotal
        FROM tCust c 
        INNER JOIN tReceipt r 
        ON r.customerID = c.custID
        INNER JOIN tRecLine rl 
        ON rl.receiptID = r.receiptID
        INNER JOIN tProduct p 
        ON rl.productID = p.productID
        WHERE c.custID = $custID
        ORDER BY r.receiptDate DESC;";
        runSQL($sql);
    } else if ($_POST['qry']=='show details for a receipt'){
        $receiptID = $_POST['receiptID'];
        $sql="SELECT
                r.receiptDate
                , c.custID
                , rl.productID
                , p.pName
                , p.size
                , p.unit
                , rl.qty
                , rl.lineTotal
            FROM tCust c 
            INNER JOIN tReceipt r 
            ON r.customerID = c.custID
            INNER JOIN tRecLine rl 
            ON rl.receiptID = r.receiptID
            INNER JOIN tProduct p 
            ON rl.productID = p.productID
            WHERE r.receiptID = $receiptID ;";
        runSQL($sql);
    } else if ($_POST['qry']=='update item quantity'){
        $receiptID = $_POST['receiptID2'];
        $productID = $_POST['productID'];
        $newQty = $_POST['newQty'];
        $sql="UPDATE tRecLine rl 
            SET rl.qty = $newQty
            WHERE rl.receiptID = $receiptID
            AND rl.productID = $productID;";
        runSQL($sql);
    } else {
        echo "No query selected";
    }

    if (0) {
    }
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
        // Check the type of $result to determine if it's a boolean or a result set
        if (is_bool($result)) {
            if ($result === TRUE) {
                printf("Query OK, %d row(s) affected\n", $mysqli->affected_rows);
                echo "<br/>";
            } else {
                printf("Query failed: %s\n", $mysqli->error);
                echo "<br/>";
            }
        } else {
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
    }

    //close connection
    $mysqli->close();
}
 
echo "</body></html>";
?>
