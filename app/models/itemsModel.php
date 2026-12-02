<?php

//Variabelen uit de controller overnemen
$action = $action ?? '';
$naam = $naam ?? '';
$beschrijving = $beschrijving ?? '';
$categorie = $categorie ?? '';
$aantal = $aantal ?? 0;
$id = $id ?? '';

//1. Verbinding
require_once __DIR__.'/../../config/conn.php';

if($action == 'index')
{
    //2. Query
    $query = "SELECT * FROM items ORDER BY aangemaakt_op DESC, id DESC";

    //3. Prepare
    $statement = $conn->prepare($query);

    //4. Execute
    $statement->execute([]);

    //5. Fetchall
    $items = $statement->fetchAll(PDO::FETCH_ASSOC);
}

if($action == 'create')
{
    //2. Query
    $query = "
        INSERT INTO items
            (naam, beschrijving, categorie, aantal)
        VALUES
            (:naam, :beschrijving, :categorie, :aantal)
    ";

    //3. Prepare
    $statement = $conn->prepare($query);

    //4. Execute
    $statement->execute([
        ":naam" => $naam,
        ":beschrijving" => $beschrijving,
        ":categorie" => $categorie,
        ":aantal" => (int) $aantal
    ]);

    //5. Resultaat:
    $opgeslagen = $statement->rowCount() == 1;
}

if($action == 'edit')
{
    //2. Query
    $query = "SELECT * FROM items WHERE id = :id";

    //3. Prepare
    $statement = $conn->prepare($query);

    //4. Execute
    $statement->execute([
        ":id" => $id
    ]);

    //5. Fetch
    $item = $statement->fetch();
}

if($action == 'update')
{
    //2. Query
    $query = "
        UPDATE items
        SET
            naam = :naam,
            beschrijving = :beschrijving,
            categorie = :categorie,
            aantal = :aantal
        WHERE
            id = :id
    ";

    //3. Prepare
    $statement = $conn->prepare($query);

    //4. Execute
    $statement->execute([
        ":naam" => $naam,
        ":beschrijving" => $beschrijving,
        ":categorie" => $categorie,
        ":aantal" => $aantal,
        ":id" => $id
    ]);
}

if($action == 'delete')
{
    //2. Query
    $query = "DELETE FROM items WHERE id = :id";

    //3. Prepare
    $statement = $conn->prepare($query);

    //4. Execute
    $statement->execute([
        ":id" => $id
    ]);
}


