<?php
    require_once"settings.php"; //Only opens settings up once
    $dbconn = @mysqli_connect ($host,$user,$pwd,$sql_db); //connects to database with settings

    if ($dbconn) { //if $dbconn is connected
        $query="SELECT * FROM car"; //select all columns from table named car
        $result = mysqli_query ($dbconn, $query); //reads from database > car > $result
        
        if ($result) { //if $result is true
            echo "<table> 
                <tr>
                    <th>ID</th>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Price</th>
                    <th>Year</th>
                </tr>"; //echo put here to prevent table heading repeating
            while ($row = mysqli_fetch_assoc($result)) {
            echo "
                <tr>
                    <td>" . $row['car_id'] . "</td>
                    <td>" . $row['make'] . "</td>
                    <td>" . $row['model'] . "</td>
                    <td>" . $row['price'] . "</td>
                    <td>" . $row['yom'] . "</td>
                </tr>";
            }
            echo"</table>"; //Very sneaky, end of table keeps repeating

        } else { //if not connected, state following message
        echo "<p> There are no cars to display</p>";
        }
    }
?>
