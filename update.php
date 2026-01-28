<?php
/**
 * Haal de inloggegevens op uit het bestand config.php
 */
include('config/config.php');
/**
 * We gaan een data sourcenamestring maken waarin alle benodigde gegevens 
 * staan die nodig zijn om een verbinding te maken met de database.
 */
$dsn = "mysql:host=$dbHost;
dbname=$dbName;
charset=UTF8";

/**
 * Maak een nieuwe PDO-Object zodat we verbinding kunnen maken
 * met de database.
 */
$pdo = new PDO($dsn, $dbUser, $dbPass);

if (isset($_POST['submit'])) {
    // Er is gedrukt op de submit-knop

    /**
     * We gaan de $_POST waarden schoonmaken met de functie
     * filter_input_array. Deze functie filtert de waarden van een
     * array met een opgegeven filter. In dit geval FILTER_SANITIZE_STRING
     */
    $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    /**
     * Maak een insert-query die de gegevens uit het formulier in de tabel zet
     * van de database
     */
    $sql = "UPDATE rollercoaster AS HAVE
        SET RollerCoaster = :rollerCoaster
           ,AmusementPark = :amusementPark
           ,Country = :country
           ,TopSpeed = :topSpeed
           ,Height = :height
           ,YearOfConstruction = :yearOfConstruction
        WHERE HAVE.Id = :id";

    /**
     * Bereidt de sql-query voor voor uitvoering in PDO
     */
    $statement = $pdo->prepare($sql);

    $statement->bindValue(':rollerCoaster', $_POST['naamAchtbaan'], PDO::PARAM_STR);
    $statement->bindValue(':amusementPark', $_POST['naamPretpark'], PDO::PARAM_STR);
    $statement->bindValue(':country', $_POST['land'], PDO::PARAM_STR);
    $statement->bindValue(':topSpeed', $_POST['topsnelheid'], PDO::PARAM_INT);
    $statement->bindValue(':height', $_POST['hoogte'], PDO::PARAM_INT);
    $statement->bindValue(':yearOfConstruction', $_POST['bouwjaar'], PDO::PARAM_STR);
    $statement->bindValue(':id', $_POST['id'], PDO::PARAM_INT);

    /**
     * Voer de geprepareerde sql-query uit
     */
    $statement->execute();

    /**
     * Zet de melding naar de gebruiker dat de update is gelukt aan
     */
    $display = "flex";

    header('Refresh:3; index.php');


} else {
    //We komen o pde update-pagina en er is nog niet op de submit-knop gedrukt

    /**
     * Maak een select-query die de gegevens uit de tabel
     * HoogsteAchtbaanVanEuropa haalt 
     */
    $sql = "SELECT   HAVE.Id
                    ,HAVE.Rollercoaster
                    ,HAVE.AmusementPark
                    ,HAVE.Country
                    ,HAVE.Topspeed
                    ,HAVE.Height
                    ,HAVE.YearOfConstruction
        FROM rollercoaster AS HAVE
        WHERE HAVE.Id = :id";
    /**
     * Met de method prepare van het PDO-Object maak je de sql-query klaar voor het PDO-Object
     * om uitgevoerd te worden. De geprepareerde sql-query stoppen we in een variabele $statement
     */
    $statement = $pdo->prepare($sql);

    /**
     * Koppel de id aan de query
     */
    $statement->bindValue(':id', $_GET['id'], PDO::PARAM_INT);

    /**
     * We voeren nu de geprepareerde sql-query uit op de database
     */
    $statement->execute();

    /**
     * Haal de geselecteerde records binnen als een array van objecten
     * en stop deze in de variabele $result
     */
    $result = $statement->fetch(PDO::FETCH_OBJ);

    // Toon de geselecteerde data uit de database
    //var_dump($result);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootsrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-3">
        <!--Titel van de pagina-->
        <div class="row justify-content-center">
            <div class="col-6">
                <h3 class="text-primary">Wijzig de achtbaangegevens</h3>
            </div>
        </div>

        <!--Melding nnar de gebruiker dat de update is gelukt-->
        <div class="row justify-content-center" style="display:<?= $display ?? 'none'; ?>">
            <div class="col-6">
                <div class="alert alert-success text-center" role="alert">
                    De gegevens zijn gewijzigd. U wordt teruggestuurd naar de index-pagina.
                </div>
            </div>
        </div>

        <!-- Het update-formulier -->
        <div class="row justify-content-center">
            <div class="col-6">
                <form action="update.php" method="POST">
                    <div class="mb-3">
                        <label for="inputNaamAchtbaan" class="form-label">Naam Achtbaan:</label>
                        <input name="naamAchtbaan" placeholder="Vul de naam van de achtbaan in" type="text"
                            class="form-control" id="inputNaamAchtbaan" value="<?= $result->Rollercoaster ??  $_POST['naamAchtbaan'] ?>">
                    </div>

                    <div class="mb-3">
                        <label for="inputNaamPretpark" class="form-label">Naam Pretpark:</label>
                        <input name="naamPretpark" placeholder="Vul de naam van de achtbaan in" type="text"
                            class="form-control" id="inputNaamPretpark" value="<?= $result->AmusementPark ??  $_POST['naamPretpark'] ?>">
                    </div>

                    <div class="mb-3">
                        <label for="inputLand" class="form-label">Land:</label>
                        <input name="land" placeholder="Vul de naam van het land in" type="text" class="form-control"
                            id="inputLand" value="<?= $result->Country ?? $_POST['land'] ?>">
                    </div>

                    <div class="mb-3">
                        <label for="inputTopsnelheid" class="form-label">Topsnelheid:</label>
                        <input name="topsnelheid" placeholder="Vul de topsnelheid in" type="number" min="0" max="255"
                            class="form-control" id="inputTopsnelheid" value="<?= $result->Topspeed ?? $_POST['topsnelheid'] ?>">
                    </div>

                    <div class="mb-3">
                        <label for="inputHoogte" class="form-label">Hoogte:</label>
                        <input name="hoogte" placeholder="Vul de hoogte in" type="number" min="0" max="255"
                            class="form-control" id="inputHoogte" value="<?= $result->Height ?? $_POST['hoogte'] ?>">
                    </div>

                    <div class="mb-3">
                        <label for="inputYearOfConstruction" class="form-label">Bouwjaar:</label>
                        <input name="bouwjaar" placeholder="Vul het bouwjaar in" type="date" min="0" max="255"
                            class="form-control" id="inputYearOfConstruction"
                            value="<?= $result->YearOfConstruction ?? $_POST['bouwjaar'] ?>">
                    </div>

                    <input name="id" type="hidden" value="<?= $result->Id ?? $_POST['id'] ?>">

                    <div class="d-grid gap-2">
                        <button name="submit" type="submit" class="btn btn-primary btn-lg mt-2">Verstuur</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>
</body>

</html>