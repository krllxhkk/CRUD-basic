<?php
if (isset($_POST['submit'])) {
    /**
     * De inloggegevens van de gebruiker van de database binnenhalen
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
   /**we gaan de $_POST waarden schoonmaken met de functie
    * filter_input_array. Deze functie filtert de waarden van een
   *aaray met een opgegeven filter. In dit geval FILTER_SANITIZE_STRING
    */    
   $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
   /**
    * Maak een insert query sie de gegevens uit het formiulier in de tabel zet
   *van de database
    */
    $sql = "INSERT INTO rollercoaster 
         (
         Rollercoaster
         , AmusementPark
         , Country
         , Topspeed
         , Height
         , YearOfConstruction
         )
         VALUES
         (
         :rollerCoaster
         , :amusementPark
         , :country
         , :topSpeed
         , :height
         , :yearOfConstruction
         )";

    /**
     * Bereidt de sql-query voor voor uitvoering in PDO
     */
    $statement = $pdo->prepare($sql);

    $statement->bindValue(':rollerCoaster', $_POST['naamAchtbaan'], PDO::PARAM_STR);
    $statement->bindValue(':amusementPark', $_POST['naamPretpark'], PDO::PARAM_STR);
    $statement->bindValue(':country', $_POST['land'], PDO::PARAM_STR);
    $statement->bindValue(':topSpeed', $_POST['topsnelheid'], PDO::PARAM_STR);
    $statement->bindValue(':height', $_POST['hoogte'], PDO::PARAM_STR);
    $statement->bindValue(':yearOfConstruction', $_POST['bouwjaar'], PDO::PARAM_STR);

    $statement->execute();

    /**
     * Geef een melding dat de gegevens zijn toevoegend
     * 
     */
    $display = 'flex';
    header("Refresh:3; index.php");
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hoogste Achtbanen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  </head>
  <body>
    <div class="container mt-3">

      <div class="row justify-content-center">
        <div class="col-6"><h3 class="text-primary">Voer een nieuwe achtbaan in:</h3></div>
      </div>
      <div class="row justify-content-center">
    <div class="col-6">
        <form action="create.php" method="POST">
            <div class="mb-3">
                <label for="inputNaamAchtbaan" class="form-label">Naam Achtbaan:</label>
                <input name="naamAchtbaan" placeholder="Vul de naam van de achtbaan in" type="text" class="form-control" id="inputNaamAchtbaan" value="<?= $_POST['naamAchtbaan'] ?? '' ?>">
                   
            </div>
            <div class="mb-3">
                <label for="inputNaamPretpark" class="form-label">Naam Pretpark:</label>
                <input name="naamPretpark" placeholder="Vul de naam van de achtbaan in" type="text" class="form-control" id="inputNaamPretpark"
                value="<?=$_POST['naamPretpark'] ?? '' ?>">
            </div>
            <div class="mb-3">
                <label for="inputLand" class="form-label">Land:</label>
                <input name="land" placeholder="Vul de naam van het land in" type="text" class="form-control" id="inputLand"
                value="<?=$_POST['land'] ?? '' ?>">
            </div>
            <div class="mb-3">
                <label for="inputTopsnelheid" class="form-label">Topsnelheid:</label>
                <input name="topsnelheid" placeholder="Vul de topsnelheid in" type="number" min="0" max="255" class="form-control" id="inputTopsnelheid"
                value="<?=$_POST['topsnelheid'] ?? '' ?>">
            </div>
            <div class="mb-3">
                <label for="inputHoogte" class="form-label">Hoogte:</label>
                <input name="hoogte" placeholder="Vul de hoogte in" type="number" min="0" max="255" class="form-control" id="inputHoogte"
                value="<?=$_POST['hoogte'] ?? '' ?>">
            </div>
            <div class="mb-3">
                <label for="inputYearOfConstruction" class="form-label">Bouwjaar:</label>
                <input name="bouwjaar" placeholder="Vul het bouwjaar in" type="date" min="0" max="255" class="form-control" id="inputYearOfConstruction"
                value="<?=$_POST['bouwjaar'] ?? '' ?>">
            </div>
            <div class="d-grid gap-2">
                <button name="submit" type="submit" class="btn btn-primary btn-lg mt-2">Verstuur</button>
            </div>
        </form>
    </div>
</div>
<div class="row justify-content-center mt-3">
    <div class="col-6">
        <a href ="index.php" class="btn btn-secondary btn-lg d-block">Terug naar overzicht

        </a>
    </div>
</div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>