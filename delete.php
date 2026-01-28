<?php
/**
 * De inloggegevens van de gebruiker van de database
 */
include ('config/config.php');
/**
 * We gaan gebruikmaken van PDO en die wil de
 * inloggegevens in een dsn-srting (data-sourcenamestring) hebben
 */
$dsn = "mysql:host=$dbHost;
dbname=$dbName; 
charset=UTF8";
/**
 * Maak een nieuwe PDO instantie aan
 */
$pdo = new PDO($dsn, $dbUser, $dbPass);
/**
 * maak een delete-query die de gegevens uit de tabel verwijderd
 */
$sql = "DELETE FROM rollercoaster
    WHERE Id = :id";
/**
 * Bereidt de sql-query voor voor uitvoering in PDO
 */
$statement = $pdo->prepare($sql);
/**
 * Koppel de id aan de query
 */
$statement->bindParam(':id', $_GET['id'], PDO::PARAM_INT);
/**
 * Voer nu dee gepreparde sql-query uit op de database
 */
 $statement->execute();
 /**
  * Stuur de gebruiker terug naar de index.php
  */
 header('Refresh:3; url=index.php');
 ?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title>CRUD met PHP en MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" 
          crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-10">
                <div class="alert alert-danger text-center" role="alert">
                    De gegevens zijn verwijderd. U wordt teruggestuurd naar de index-pagina.
                </div>
            </div>
        </div>\
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" 
        crossorigin="anonymous">
</script>
</body>
</html>