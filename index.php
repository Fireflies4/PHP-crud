<?php

//Homepage: de controller haalt via het Model alle items op en toont de View
//Met index.php?action=edit&id=3 toont de controller het bewerkformulier van item 3
$action = $_GET['action'] ?? 'index';
require __DIR__.'/app/Http/Controllers/itemsController.php';
