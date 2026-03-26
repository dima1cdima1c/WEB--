<?php
header('Contenr-Type: text/html; charset=UTF-8');

$movies = simplexml_load_file('movies.xml');
$serials = simplexml_load_file('serials.xml');
$json = file_get_contents('kinopoisk_top250.json');
$data = json_decode($json, true);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список фильмов и сериалов</title>
</head>
<body>


<table>
<th>

<h1>Фмльмы</h1>
<table border="1" cellpadding="5">
    <tr>
        <th>Название</th>
        <th>Год</th>
        <th>UMDb</th>
</tr>
<?php foreach ($movies->movie as $movie): ?>
<tr>
    <td><?= $movie->title_russian ?></td>
    <td><?= $movie->year ?></td>
    <td><?= $movie->imdb['rating'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<br>

</th>

<th>
<h1>Сериалы</h1>
<table border="1" cellpadding="5">
    <tr>
        <th>Название</th>
        <th>Год</th>
        <th>UMDb</th>
</tr>
<?php foreach ($serials->movie as $movie): ?>
<tr>
    <td><?= $movie->title_russian ?></td>
    <td><?= $movie->year ?></td>
    <td><?= $movie->imdb['rating'] ?></td>
</tr>
<?php endforeach; ?>
</table>

<br>

</th>
</table>


<p><b></b></p>

<table border="1" cellpadding="5">
    <tr>
        <th>Название</th>
        <th>Год</th>
        <th>Жанр</th>
        <th>Рейтинг</th>
</tr>
<?php foreach ($data as $film): ?>
<tr>
    <td><?= $film['title'] ?></td>
    <td><?= $film['year'] ?></td>
    <td><?= $film['genre'] ?></td>
    <td><?= $film['rating'] ?></td>
</tr>
<?php endforeach; ?>


</table>


</body>
</html>