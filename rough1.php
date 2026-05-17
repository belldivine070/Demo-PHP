<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise on array</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .section {
            margin-bottom: 3rem;
            padding: 2rem;
            border-radius: 0.5rem;
            background-color: #f8f9fa;
        }

        .card {
            margin-bottom: 1rem;
        }

        .sub-section {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #e9ecef;
            border-radius: 0.25rem;
        }
    </style>
</head>

<body class="container py-4">
    <?php
    $data = [
        'movies' => [
            [
                'name' => 'The Last Knight',
                'directedBy' => 'James Brown',
                'releaseYear' => '2014',
                'movieUrl' => 'http://movie.com/lastknight1'
            ],
            [
                'name' => 'The Dark Knight',
                'directedBy' => 'Christopher Nolan',
                'releaseYear' => '2008',
                'movieUrl' => 'http://movie.com/darkknight'
            ],
            [
                'name' => 'Inception',
                'directedBy' => 'Christopher Nolan',
                'releaseYear' => '2010',
                'movieUrl' => 'http://movie.com/inception'
            ],
            [
                'name' => 'Interstellar',
                'directedBy' => 'Christopher Nolan',
                'releaseYear' => '2014',
                'movieUrl' => 'http://movie.com/interstellar'
            ],
            [
                'name' => 'The Shawshank Redemption',
                'directedBy' => 'Frank Darabont',
                'releaseYear' => '1994',
                'movieUrl' => 'http://movie.com/shawshank'
            ]
        ],

        'phoneNumbers' => [
            [
                'name' => 'Michael Scott',
                'contact' => '+2347047137084',
                'email' => 'michael.scott@example.com'
            ],
            [
                'name' => 'Jim Halpert',
                'contact' => '+2347047137085',
                'email' => 'jim.halpert@example.com'
            ],
            [
                'name' => 'Pam Beesly',
                'contact' => '+2347047137086',
                'email' => 'pam.beesly@example.com'
            ],
            [
                'name' => 'Dwight Schrute',
                'contact' => '+2347047137087',
                'email' => 'dwight.schrute@example.com'
            ],
            [
                'name' => 'Angela Martin',
                'contact' => '+2347047137088',
                'email' => 'angela.martin@example.com'
            ]
        ],

        'books' => [
            [
                'name' => 'The Locked Princess',
                'author' => 'Daniel Reels',
                'releaseYear' => '2024-06-10',
                'purchaseUrl' => 'http://example.com/lockedprincess'
            ],
            [
                'name' => 'Game of Thrones',
                'author' => 'George R.R. Martin',
                'releaseYear' => '1996-08-01',
                'purchaseUrl' => 'http://example.com/got'
            ],
            [
                'name' => 'Harry Potter',
                'author' => 'J.K. Rowling',
                'releaseYear' => '1997-06-26',
                'purchaseUrl' => 'http://example.com/hp'
            ],
            [
                'name' => 'The Hobbit',
                'author' => 'J.R.R. Tolkien',
                'releaseYear' => '1937-09-21',
                'purchaseUrl' => 'http://example.com/hobbit'
            ],
            [
                'name' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'releaseYear' => '1925-04-10',
                'purchaseUrl' => 'http://example.com/gatsby'
            ]
        ],

        'bishop' => [
            'harmony' => [
                "school" => [
                    [
                        "name" => "Angela Brown",
                        'schoolAttended' => "Community Secondary School",
                        'age' => 22,
                    ]
                ],
                'cinema' => [
                    'name' => 'Christ Jesus',
                    'schoolAttended' => 'Federal State School',
                    'age' => 32,
                ]
            ],

            'favour' => [
                "school" => [
                    [
                        "name" => "Gift Brown",
                        'schoolAttended' => "Community Secondary School",
                        'age' => 22,
                    ]
                ],
                'cinema' => [
                    'name' => 'John Jesus',
                    'schoolAttended' => 'Federal State School',
                    'age' => 32,
                ]
            ]
        ]
    ];
    ?>

    <h1 class="text-center mb-4">Array Exercise with Bootstrap</h1>

    <!-- Movies Section -->
    <div class="section">
        <h2 class="mb-4">Movies</h2>
        <div class="row">
            <?php foreach ($data['movies'] as $movie): ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= $movie['name'] ?></h5>
                            <p class="card-text">
                                <strong>Director:</strong> <?= $movie['directedBy'] ?><br>
                                <strong>Year:</strong> <?= $movie['releaseYear'] ?>
                            </p>
                            <a href="<?= $movie['movieUrl'] ?>" class="btn btn-primary" target="_blank">View Movie</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Contacts Section -->
    <div class="section">
        <h2 class="mb-4">Contacts</h2>
        <div class="row">
            <?php foreach ($data['phoneNumbers'] as $contact): ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= $contact['name'] ?></h5>
                            <p class="card-text">
                                <strong>Phone:</strong> <?= $contact['contact'] ?><br>
                                <strong>Email:</strong> <?= $contact['email'] ?>
                            </p>
                            <a href="mailto:<?= $contact['email'] ?>" class="btn btn-outline-primary">Email</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Books Section -->
    <div class="section">
        <h2 class="mb-4">Books</h2>
        <div class="row">
            <?php foreach ($data['books'] as $book): ?>
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= $book['name'] ?></h5>
                            <p class="card-text">
                                <strong>Author:</strong> <?= $book['author'] ?><br>
                                <strong>Published:</strong> <?= $book['releaseYear'] ?>
                            </p>
                            <a href="<?= $book['purchaseUrl'] ?>" class="btn btn-primary" target="_blank">Purchase</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bishop Section -->
    <div class="section">
        <h2 class="mb-4">Bishop Information</h2>

        <!-- Harmony Subsection -->
        <div class="sub-section">
            <h3>Harmony</h3>
            <div class="row">
                <!-- School Information -->
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">School Information</h5>
                            <?php foreach ($data['bishop']['harmony']['school'] as $school): ?>
                                <p class="card-text">
                                    <strong>Name:</strong> <?= $school['name'] ?><br>
                                    <strong>School Attended:</strong> <?= $school['schoolAttended'] ?><br>
                                    <strong>Age:</strong> <?= $school['age'] ?>
                                </p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Cinema Information -->
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Cinema Information</h5>
                            <?php $cinema = $data['bishop']['harmony']['cinema']; ?>
                            <p class="card-text">
                                <strong>Name:</strong> <?= $cinema['name'] ?><br>
                                <strong>School Attended:</strong> <?= $cinema['schoolAttended'] ?><br>
                                <strong>Age:</strong> <?= $cinema['age'] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Favour Subsection -->
        <div class="sub-section mt-4">
            <h3>Favour</h3>
            <div class="row">
                <!-- School Information -->
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">School Information</h5>
                            <?php foreach ($data['bishop']['favour']['school'] as $school): ?>
                                <p class="card-text">
                                    <strong>Name:</strong> <?= $school['name'] ?><br>
                                    <strong>School Attended:</strong> <?= $school['schoolAttended'] ?><br>
                                    <strong>Age:</strong> <?= $school['age'] ?>
                                </p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Cinema Information -->
                <div class="col-md-6 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Cinema Information</h5>
                            <?php $cinema = $data['bishop']['favour']['cinema']; ?>
                            <p class="card-text">
                                <strong>Name:</strong> <?= $cinema['name'] ?><br>
                                <strong>School Attended:</strong> <?= $cinema['schoolAttended'] ?><br>
                                <strong>Age:</strong> <?= $cinema['age'] ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bishop Section -->
<div class="section">
    <h2 class="mb-4">Bishop Information</h2>
    
    <?php foreach ($data['bishop'] as $groupName => $groupData): ?>
            <div class="sub-section mt-4">
                <h3><?= ucfirst($groupName) ?></h3>
                <div class="row">
                    <!-- School Information -->
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">School Information</h5>
                                <?php foreach ((array) $groupData['school'] as $member): ?>
                                    <p class="card-text">
                                        <strong>Name:</strong> <?= htmlspecialchars($member['name']) ?><br>
                                        <strong>School Attended:</strong> <?= htmlspecialchars($member['schoolAttended']) ?><br>
                                        <strong>Age:</strong> <?= htmlspecialchars($member['age']) ?>
                                    </p>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
    
                    <!-- Cinema Information -->
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Cinema Information</h5>
                                <?php
                                // Check if cinema is a direct array or contains multiple entries
                                if (isset($groupData['cinema']['name'])) {
                                    // Single cinema entry
                                    $cinema = $groupData['cinema']; ?>
                                    <p class="card-text">
                                        <strong>Name:</strong> <?= htmlspecialchars($cinema['name']) ?><br>
                                        <strong>School Attended:</strong> <?= htmlspecialchars($cinema['schoolAttended']) ?><br>
                                        <strong>Age:</strong> <?= htmlspecialchars($cinema['age']) ?>
                                    </p>
                                <?php } else {
                                    // Multiple cinema entries
                                    foreach ((array) $groupData['cinema'] as $cinema): ?>
                                        <p class="card-text">
                                            <strong>Name:</strong> <?= htmlspecialchars($cinema['name']) ?><br>
                                            <strong>School Attended:</strong> <?= htmlspecialchars($cinema['schoolAttended']) ?><br>
                                            <strong>Age:</strong> <?= htmlspecialchars($cinema['age']) ?>
                                        </p>
                                    <?php endforeach;
                                } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>