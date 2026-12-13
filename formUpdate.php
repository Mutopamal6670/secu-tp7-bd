<?php

?>

<form action="updatePerson.php" method="post">
    <label for="nom">ID: <input type="text" name="valid" id="form_id"></label>
    <label for="nom">Nom: <input type="text" name="valNom" id="form_nom"></label>
    <label for="prenom">Prenom: <input type="text" name="valPrenom" id="form_prenom"></label>
    <label for="points">Points: <input type="text" name="valPoints" id="form_points"></label>
    
    <div>
        <button type="submit" name="action" value="add">Edit</button>
    </div>
    
</form>