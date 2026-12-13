<?php

    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "db_persons";
    $port = 3306;
    $connection = "";

    try {
        $connection = mysqli_connect($host, $user, $password, $dbname, $port);   

        $sql = "DELETE FROM person WHERE id = ?";
        $statement = $connection -> prepare($sql);

        echo "Connection worked in addPerson";
    }
    catch (mysqli_sql_exception) {
        echo "Could not connect";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = trim($_POST['valid']);
        $statement -> bind_param("i", $id);

        if ($statement -> execute()) {
                echo "Line deleted with id: " . $connection -> insert_id .")";
                $statement -> close();
        }                    
    }

    $connection -> close();

    header("Location: index.php");
    exit();

?>