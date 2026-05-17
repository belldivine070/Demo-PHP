<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>Demo</title>
</head>
<body>
    <h1>Recommended Books</h1>
    <?php
    $books = [
        "The book off life",
        "The book of Faith",
        "The after life",
        "Walking Dead",
    ];
    ?>
    <ul>

        <?php foreach ($books as $book): ?>
                <li> <?= $book ?> </li>   
        <?php endforeach; ?>
    </ul>
</body>
</html>