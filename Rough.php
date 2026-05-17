<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excercise</title>
</head>
<body>

    <?php 
    
        $phone = [
            'movies' => [
                [   
                    'name' => 'The last knight',
                    'directedBy'=> 'James Brown',
                    'releaseYear' => '2014',
                    'movieUrl' => 'http://movie.com',
                ],
                [   
                    'name' => 'The last knight',
                    'directedBy'=> 'James Brown',
                    'releaseYear' => '2002',
                    'movieUrl' => 'http://movie.com',
                ],
                [   
                    'name' => 'The last knight',
                    'directedBy'=> 'James Brown',
                    'releaseYear' => '2015',
                    'movieUrl' => 'http://movie.com',
                ],
                [   
                    'name' => 'The last knight',
                    'directedBy'=> 'James Brown',
                    'releaseYear' => '1999',
                    'movieUrl' => 'http://movie.com',
                ],
                [   
                    'name' => 'The last knight',
                    'directedBy'=> 'James Brown',
                    'releaseYear' => '2019',
                    'movieUrl' => 'http://movie.com',
                ],
            ],

            'phoneNumbers' => [
                [
                    'name' => 'micheal',
                    'contact'=> '+2347047137084',
                    'email'=> 'belldivine849@gmail.com',
                ],
                [
                    'name' => 'micheal',
                    'contact'=> '+2347047137084',
                    'email'=> 'belldivine849@gmail.com',
                ],
                [
                    'name' => 'micheal',
                    'contact'=> '+2347047137084',
                    'email'=> 'belldivine849@gmail.com',
                ],
                [
                    'name' => 'micheal',
                    'contact'=> '+2347047137084',
                    'email'=> 'belldivine849@gmail.com',
                ],
                [
                    'name' => 'micheal',
                    'contact'=> '+2347047137084',
                    'email'=> 'belldivine849@gmail.com',
                ],
                [
                    'name' => 'micheal',
                    'contact'=> '+2347047137084',
                    'email'=> 'belldivine849@gmail.com',
                ],
                [
                    'name' => 'micheal',
                    'contact'=> '+2347047137084',
                    'email'=> 'belldivine849@gmail.com',
                ],
            ],

            'books' => [
                [
                    'name'=> 'THE LOCKED PRINCES',
                    'author' => 'Daniels reels',
                    'releaseYear' => 6-10-2024,
                    'purchaseUrl' => 'http://example.com'
                ],
                [
                    'name'=> 'THE LOCKED PRINCES',
                    'author' => 'Daniels reels',
                    'releaseYear' => 6-10-2024,
                    'purchaseUrl' => 'http://example.com'
                ],
                [
                    'name'=> 'THE LOCKED PRINCES',
                    'author' => 'Daniels reels',
                    'releaseYear' => 6-10-2024,
                    'purchaseUrl' => 'http://example.com'
                ],
                [
                    'name'=> 'THE LOCKED PRINCES',
                    'author' => 'Daniels reels',
                    'releaseYear' => 6-10-2024,
                    'purchaseUrl' => 'http://example.com'
                ],
                [
                    'name'=> 'THE LOCKED PRINCES',
                    'author' => 'Daniels reels',
                    'releaseYear' => 6-10-2024,
                    'purchaseUrl' => 'http://example.com'
                ],
                [
                    'name'=> 'THE LOCKED PRINCES',
                    'author' => 'Daniels reels',
                    'releaseYear' => 6-10-2024,
                    'purchaseUrl' => 'http://example.com'
                ],
            ]
        ];

    ?>


        <div>
            <?php
                for ($i = 0; $i <= count($phone['movies']); $i++) {
                    echo '<div>';
                        foreach ($movies as $key => $value) {
                            echo $movies[$key]['phone'] . ' ' . $value['name'];
                        }
                    echo '</div>';
                }
            ?>
        </div>
    <!-- <div>
        <div>
            <div class="">
                <?php  foreach($phone as $movies) : ?>
                    <div>
                        <li>
                            <div>
                                <a href="<?= $phones['movieUrl'] ?>">
                                    <?= $phones['movies']['name'] ?> 
                                    <?= $phones['directedBy'] ?>
                                    (<?= $phones['releaseYear'] ?>)
                                </a>
                            </div>
                        </li>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="">
                <?php  foreach($phone as $contacts) : ?>
                    <div>
                        <li>
                            <div>
                                <?= $phones['phoneNumbers']['na me'] ?> 
                                <?= $phones['contact'] ?>
                            </div>
                        </li>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="">
                <?php foreach ($phone as $books): ?>
                    <div>
                        <li>
                            <div>
                                <a href="<?= $books['purchaseUrl'] ?>">
                                    <?= $phones['books']['name'] ?> 
                                    <?= $phones['author'] ?>
                                    (<?= $phones['releaseYear'] ?>)

                                </a> 
                            </div>
                        </li>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div> -->
    <h1>Movies</h1>
    <div>
        <?php foreach ($data['movies'] as $movie): ?>
            <div>
                <a href="<?= $movie['movieUrl'] ?>">
                    <?= $movie['name'] ?>
                    (Directed by: <?= $movie['directedBy'] ?>,
                    Released: <?= $movie['releaseYear'] ?>)
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    
    <h1>Contacts</h1>
    <div>
        <?php foreach ($data['phoneNumbers'] as $contact): ?>
            <div>
                <?= $contact['name'] ?> -
                Phone: <?= $contact['contact'] ?>,
                Email: <?= $contact['email'] ?>
            </div>
        <?php endforeach; ?>
    </div>
    
    <h1>Books</h1>
    <div>
        <?php foreach ($data['books'] as $book): ?>
            <div>
                <a href="<?= $book['purchaseUrl'] ?>">
                    <?= $book['name'] ?> by <?= $book['author'] ?>
                    (Released: <?= $book['releaseYear'] ?>)
                </a>
            </div>
        <?php endforeach; ?>
    </div>
    </body>
    
    </html>
</body>
</html>