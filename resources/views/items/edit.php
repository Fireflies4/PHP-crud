<?php
require_once __DIR__.'/../../../config/config.php';

//Variabelen die de controller meegeeft
$item = $item ?? [];
?>
<!doctype html>
<html lang="nl">

<head>
    <title>Voorraadbeheer / Items / Bewerken</title>
    <?php require_once __DIR__.'/../components/head.php'; ?>
</head>

<body>

    <?php require_once __DIR__.'/../components/header.php'; ?>

    <div class="container">
        <h1>Item bewerken</h1>
        <a href="<?php echo $base_url; ?>/index.php">&lt; Terug naar home</a>

        <form action="<?php echo $base_url; ?>/app/Http/Controllers/itemsController.php" method="POST">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">

            <div class="form-group">
                <label for="naam">Naam:</label>
                <input type="text" name="naam" id="naam" maxlength="100" class="form-input" value="<?php echo htmlspecialchars($item['naam']); ?>" required>
            </div>

            <div class="form-group">
                <label for="beschrijving">Beschrijving:</label>
                <textarea name="beschrijving" id="beschrijving" rows="4" class="form-input" required><?php echo htmlspecialchars($item['beschrijving']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="categorie">Categorie:</label>
                <input type="text" name="categorie" id="categorie" maxlength="50" class="form-input" value="<?php echo htmlspecialchars($item['categorie']); ?>" required>
            </div>

            <div class="form-group">
                <label for="aantal">Aantal:</label>
                <input type="number" min="0" name="aantal" id="aantal" class="form-input" value="<?php echo $item['aantal']; ?>" required>
            </div>

            <input type="submit" value="Wijzigingen opslaan">

        </form>
    </div>

</body>

</html>
