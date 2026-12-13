<?php

    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "db_persons";
    $port = 3306;
    $connection = "";

    try {
        $connection = mysqli_connect($host, $user, $password, $dbname, $port);   

        $sql = "INSERT INTO person (nom, prenom, points) VALUES(?, ?, ?)";
        $statement = $connection -> prepare($sql);

        echo "Connection worked in addPerson";
    }
    catch (mysqli_sql_exception) {
        echo "Could not connect";
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom = trim($_POST['valNom']);
        $prenom = trim($_POST['valPrenom']);
        $points = (float)trim($_POST['valPoints']);

        $statement -> bind_param("ssd", $nom, $prenom, $points);

        if ($statement -> execute()) {
                echo "New line added with id: " . $connection -> insert_id .")";
                $statement -> close();
        }                    
    }

    $connection -> close();

    header("Location: index.php");
    exit();

?>