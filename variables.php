<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
    <style>
        body{
            place-items: center;
            margin: 0px;
            height: 100vh;
            font-family: sans-serif;
            display: grid;
        }
    </style>
</head>
<body>
    <?php 
        $name = "Dark Matter";
        $read = true; 

        if ($read) {
            $message = "You have read $name";
        } else {
            $message = "You have NOT read $name";
        }
        
    ?>

    <h1>
        <?= $message ?>  
    </h1>

    <p>
        <?= $books[1] ?>
    </p>
</body>
</html>