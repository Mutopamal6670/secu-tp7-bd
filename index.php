<?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "db_persons";
    $port = 3306;
    $connection = "";

    //using the mysqli connetivity
    try {
        $connection = mysqli_connect($host, $user, $password, $dbname, $port);   
        
        $stm = " SELECT * FROM person";

        $result = $connection -> query($stm);
    }
    catch (mysqli_sql_exception) {
        echo "Could not connect";
    }

    $total_lines = 0;
    $total_points = 0;

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr class="row_heading">
                <th class="col_number">Num</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Points</th>
                <!-- <th>Select</th> -->
            </tr>
        </thead>
        <tbody>
            <?php

            if ($result && $result -> num_rows > 0) {
                while ($row = $result -> fetch_assoc()) {
                    $total_points += $row['points'];
                    $total_lines += 1;
                    echo "<tr>";
                    echo "<td class='col_text'>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td class='col_text'>" . htmlspecialchars($row['nom']) . "</td>";
                    echo "<td class='col_text'>" . htmlspecialchars($row['prenom']) . "</td>";
                    echo "<td class='col_text'>" . htmlspecialchars($row['points']) . "</td>";
                    echo "</tr>";
                }
                echo "<tr>";
                
                
                echo "</tr>";
            }                  
            ?>
        </tbody>
    </table>
    <div id="cont">
        <div id="poids">
            <?php echo $total_lines . " ligne(s)";?>
        </div>

        <div id="tot">
            <?php echo "Total point(s) = " . $total_points?>;
        </div>
    </div>
    <a id="forJson" href="dataJson.php">Console Tableau</a>
    <a id="forAdd" href="formAdd.php">Ajouter</a>
    <a id="forUpdate" href="formUpdate.php">Update</a>
    <a id="forDel" href="formDelete.php">Delete</a>

</body>
</html>