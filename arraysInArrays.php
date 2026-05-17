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
            [
                "name"=> "The death aof a king",
                "author"=> "Donald .J. Prince",
                "releaseYear"=> 2012,
                "purchaseUrl"=> "http://example.com",
            ],
            [
                "name"=> "The fall of America",
                "author"=> "Gorge samson",
                "releaseYear" => 2007,
                "purchaseUrl"=> "http://example.com",
            ],
            [
                "name"=> "The great wall",
                "author"=> "Jonah alexander",
                "releaseYear"=> 2002,
                "purchaseUrl"=> "http://example.com",
            ],
            [
                "name"=> "Troy",
                "author"=> "Bell-Gam Philip",
                "releaseYear"=> 2011,
                "purchaseURl"=> "http://example.com",
            ]
        ];

        function filterByAuthor($books, $author)
        {
            $filteredBooks = [];

            foreach ($books as $book) {
                if ($book['author'] === $author) {
                    $filteredBooks[] = $book;
                }

            }
            return $filteredBooks;
        };

    ?>

    <ul>
        <?php foreach (filterByAuthor(books: $books, author: 'Bell-Gam Philip') as $book) : ?> 
            <li>
                <a href="<?= $book['purchaseUrl'] ?>">
                    <?= $book['name']; ?> (<?= $book['releaseYear']  ?>)
                </a>
            </li>
        <?php endforeach ?>
    </ul>
</body>
</html>