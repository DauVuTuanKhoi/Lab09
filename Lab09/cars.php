<?php
    require_once"settings.php";
    if ($dbconn) {
        $query = "SELECT * FROM cars";
        $result = mysqli_query($dbconn, $query);
        if ($result) {
            echo "<h2>Car Record</h2>";
            echo "<table border = '1'>";
                echo "<thead><tr>";
                    echo "<th>Car ID</th>";
                    echo "<th>Make</th>";
                    echo "<th>Model</th>";
                    echo "<th>Price</th>";
                    echo "<th>Yom</th>";
                echo "</tr></thead>";
                
                echo "<tbody>";
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['car_id'] . "</td>";
                        echo "<td>" . $row['make'] . "</td>";
                        echo "<td>" . $row['model'] . "</td>";
                        echo "<td>" . $row['price'] . "</td>";
                        echo "<td>" . $row['yom'] . "</td>";
                        echo "</tr>";
                    }
                echo "</tbody>";
            echo "</table>";
        }
        else {
            echo "<p>There are no cards to display</p>";
        }
        mysqli_close($dbconn);
    }else echo "<p>Unable to connect to the db</p>";




?>