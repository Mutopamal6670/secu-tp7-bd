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
    

    if ($result && $result -> num_rows > 0) {

        $rows = $result -> fetch_all(MYSQLI_ASSOC);
        $json_persons = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        echo $json_persons;
    }  

    echo "<a href='index.php' style=
            'border: none;
            background-color: blue;
            border-radius: 5px;
            text-decoration: none;
            height: 25px;
            width: 250px;
            color: white;
            font-weight: bold;'
        }> Retour </a>";

?>