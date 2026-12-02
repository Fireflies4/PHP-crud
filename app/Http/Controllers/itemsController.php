<?php

session_start();

require_once __DIR__.'/../../../config/config.php';

$action = $action ?? ($_POST['action'] ?? '');

if($action == 'index')
{
    require __DIR__.'/../../models/itemsModel.php';

    $success = $_SESSION['success'] ?? '';
    unset($_SESSION['success']);

    //De records doorgeven aan de View
    require __DIR__.'/../../../resources/views/items/index.php';
    exit;
}

if($action == 'edit')
{
    if(is_numeric($_GET['id'] ?? null)) {
        $id = $_GET['id'];
    } else {
        echo "Je hebt geen geldige id meegegeven";
        exit();
    }

    require __DIR__.'/../../models/itemsModel.php';

    if(!$item) {
        echo "Dit item bestaat niet.";
        exit();
    }

    require __DIR__.'/../../../resources/views/items/edit.php';
    exit;
}

//Vanaf hier worden alleen formulieren verwerkt die via POST zijn verstuurd
if($_SERVER['REQUEST_METHOD'] != 'POST')
{
    header('Location: ' . $base_url . '/index.php');
    exit;
}

if($action == 'create')
{
    //Variabelen vullen
    $naam = trim($_POST['naam'] ?? '');
    $beschrijving = trim($_POST['beschrijving'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $aantal = trim($_POST['aantal'] ?? '');

    //Invoer controleren, per veld een foutmelding
    $errors = [];

    if($naam == '')
    {
        $errors['naam'] = "Vul een naam in.";
    }
    else if(mb_strlen($naam) > 100)
    {
        $errors['naam'] = "De naam mag maximaal 100 tekens lang zijn.";
    }

    if($beschrijving == '')
    {
        $errors['beschrijving'] = "Vul een beschrijving in.";
    }

    if($categorie == '')
    {
        $errors['categorie'] = "Vul een categorie in.";
    }
    else if(mb_strlen($categorie) > 50)
    {
        $errors['categorie'] = "De categorie mag maximaal 50 tekens lang zijn.";
    }

    if($aantal == '')
    {
        $errors['aantal'] = "Vul een aantal in.";
    }
    else if(!ctype_digit($aantal))
    {
        //ctype_digit controleert of het aantal alleen uit cijfers bestaat (dus geen min-teken of komma)
        $errors['aantal'] = "Het aantal moet een heel getal van 0 of hoger zijn.";
    }

    //Bij fouten: terug naar het formulier met de foutmeldingen en de ingevulde waarden
    if(count($errors) > 0)
    {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = [
            'naam' => $naam,
            'beschrijving' => $beschrijving,
            'categorie' => $categorie,
            'aantal' => $aantal
        ];

        header('Location: ' . $base_url . '/resources/views/items/create.php');
        exit;
    }

    //Opslaan via het Model:
    require __DIR__.'/../../models/itemsModel.php';

    //Gelukt
    if($opgeslagen)
    {
        $_SESSION['success'] = 'Item "' . $naam . '" is toegevoegd.';
        header('Location: ' . $base_url . '/index.php');
        exit;
    }

    $_SESSION['errors'] = ['algemeen' => "Er ging iets mis bij het opslaan."];
    $_SESSION['old'] = [
        'naam' => $naam,
        'beschrijving' => $beschrijving,
        'categorie' => $categorie,
        'aantal' => $aantal
    ];
    header('Location: ' . $base_url . '/resources/views/items/create.php');
    exit;
}

if($action == 'update')
{
    if(is_numeric($_POST['id'] ?? null)) {
        $id = $_POST['id'];
    } else {
        echo "Je hebt geen geldige id meegegeven";
        exit();
    }

    //Variabelen vullen
    $naam = $_POST['naam'] ?? '';
    $beschrijving = $_POST['beschrijving'] ?? '';
    $categorie = $_POST['categorie'] ?? '';

    if(is_numeric($_POST['aantal'] ?? null)) {
        $aantal = $_POST['aantal'];
    } else {
        $aantal = 0;
    }

    require __DIR__.'/../../models/itemsModel.php';

    header('Location:' . $base_url .'/index.php?msg=Je item is bewerkt');
    exit;
}

if($action == 'delete')
{
    if(is_numeric($_POST['id'] ?? null)) {
        $id = $_POST['id'];
    } else {
        echo "Je hebt geen geldige id meegegeven";
        exit();
    }

    require __DIR__.'/../../models/itemsModel.php';

    header('Location:' . $base_url .'/index.php?msg=Je item is verwijderd');
    exit;
}

//Onbekende actie: terug naar home
header('Location: ' . $base_url . '/index.php');
exit;
