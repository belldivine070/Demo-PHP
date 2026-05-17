<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise</title>
</head>
<body>
    <?php 
    $phone = [
        'movies' => [
            [   
                'name' => 'The Last Knight',
                'directedBy' => 'James Brown',
                'releaseYear' => '2014',
                'movieUrl' => 'http://movie.com',
            ],
            [   
                'name' => 'The Dark Knight',
                'directedBy' => 'Christopher Nolan',
                'releaseYear' => '2008',
                'movieUrl' => 'http://movie.com',
            ],
        ],

        'phoneNumbers' => [
            [
                'name' => 'Michael',
                'contact' => '+2347047137084',
                'email' => 'belldivine849@gmail.com',
            ],
        ],

        'books' => [
            [
                'name' => 'THE LOCKED PRINCESS',
                'author' => 'Daniels Reels',
                'releaseYear' => 'June 10, 2024', // <!-- Improved date format -->
                'purchaseUrl' => 'http://example.com',
            ],
        ]
    ];
    ?>

    <section>
        <h2>Movies</h2>
        <ul>
            <?php foreach ($phone['movies'] as $movie): ?>
                <li>
                    <a href="<?= $movie['movieUrl'] ?? '#' ?>">
                        <?= $movie['name'] ?> - Directed by <?= $movie['directedBy'] ?> (<?= $movie['releaseYear'] ?>)
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section>
        <h2>Contacts</h2>
        <ul>
            <?php foreach ($phone['phoneNumbers'] as $contact): ?>
                <li>
                    <strong><?= $contact['name'] ?></strong> - 
                    <?= $contact['contact'] ?> - 
                    <a href="mailto:<?= $contact['email'] ?>"><?= $contact['email'] ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section>
        <h2>Books</h2>
        <ul>
            <?php foreach ($phone['books'] as $book): ?>
                <li>
                    <a href="<?= $book['purchaseUrl'] ?? '#' ?>">
                        <?= $book['name'] ?> by <?= $book['author'] ?> (<?= $book['releaseYear'] ?>)
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</body>
</html>