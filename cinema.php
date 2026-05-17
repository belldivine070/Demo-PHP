<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excercise</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body>
    <?php 
	$movie['title'][0] = "Beekeeper";
	$movie['genre'][0] = "comedy, drama";
	$movie['year'][0] = 2015;
	$movie['director'][0] = "Donald .J. Trump";
	$movie['language'][0] = "English";
	$movie['cover_img'][0] = "";
	$movie['pg_rating'][0] = "PG";
	$movie['rating'][0] = 5;
	$movie['cast'][0] = "Elon Musk, ";
	
	$movie['title'][1] = "Mortal Kombat";
	$movie['genre'][1] = "comedy, drama";
	$movie['year'][1] = 2010;
	$movie['director'][1] = "Gebrrielle James";
	$movie['language'][1] = "English";
	$movie['cover_img'][1] = "";
	$movie['pg_rating'][1] = "PG";
	$movie['rating'][1] = 5;
	$movie['cast'][1] = "Bell Houson ";

	$movie['title'][2] = "Mortal Kombat";
	$movie['genre'][2] = "comedy, drama";
	$movie['year'][2] = 2010;
	$movie['director'][2] = "Gebrrielle James";
	$movie['language'][2] = "English";
	$movie['cover_img'][2] = "";
	$movie['pg_rating'][2] = "PG";
	$movie['rating'][2] = 5;
	$movie['cast'][2] = "Bell Houson ";
	
	$c = count($movie['title']);
	//die("$c");
    ?>

        <div>
           <table class="table">
		   <thead>
			   <tr>
				   <th>S/N</th>
				   <th>Title</th>
				   <th>Genre</th>
				   <th>Year</th>
				   <th>Director</th>
				   <th>Language</th>
				   <th>Cover Image</th>
				   <th>PG Rating</th>
				   <th>Rating</th>
				   <th>Cast</th>
			   </tr>
		   </thead>
		   <tbody>
		   <?php
		 /* for($i=0, $j=1; $i < count($movie['title']); $i++, $j++){
			   echo "
			   <tr>
			   <td>$j</td>
			   <td>{$movie['title'][$i]}</td>
			   <td>{$movie['genre'][$i]}</td>
			   <td>{$movie['year'][$i]}</td>
			   <td>{$movie['director'][$i]}</td>
			   <td>{$movie['language'][$i]}</td>
			   <td>{$movie['pg_rating'][$i]}</td>
			   <td>{$movie['rating'][$i]}</td>
			   <td>{$movie['cast'][$i]}</td>
			   </tr>
			   ";
		   }*/
		 for($k = 0; $k<count($movie['title']);$k++){
			 $l=$k+1;
			 echo "<tr><td>$l</td>";
				  foreach($movie as $key => $value){
			   echo "<td>{$movie[$key][$k]}</td>\n";
			  }
			  echo "</tr>\n";
		   }
		   
		   ?>
		   
		   </tbody>
		   </table>
               
    </div>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>	