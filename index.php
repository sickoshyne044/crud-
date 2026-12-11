
<?php
$conn = mysqli_connect("localhost", "root", "", "crud");

if (!$conn) {
    die("Blad polaczenia: " . mysqli_connect_error());
}

// Dodawanie notatki
if (isset($_POST['dodaj'])) {
    $tytul = $_POST['tytul'];
    $tresc = $_POST['tresc'];

    mysqli_query($conn, "INSERT INTO notatki (tytul, tresc) VALUES ('$tytul', '$tresc')");
}

// Usuwanie notatki
if (isset($_GET['usun'])) {
    $id = $_GET['usun'];

    mysqli_query($conn, "DELETE FROM notatki WHERE id = $id");
}

// Edytowanie notatki
if (isset($_POST['zapisz'])) {
    $id = $_POST['id'];
    $tytul = $_POST['tytul'];
    $tresc = $_POST['tresc'];

    mysqli_query($conn, "UPDATE notatki SET tytul='$tytul', tresc='$tresc' WHERE id=$id");
}

$wynik = mysqli_query($conn, "SELECT * FROM notatki");
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Mój Notatnik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Mój Notatnik</h1>

<h2>Dodaj notatkę</h2>

<form method="POST">
    <input type="text" name="tytul" placeholder="Tytuł notatki" required>
    <br><br>

    <textarea name="tresc" placeholder="Treść notatki" required></textarea>
    <br><br>

    <button type="submit" name="dodaj">Dodaj</button>
</form>

<hr>

<h2>Moje notatki</h2>

<?php while ($notatka = mysqli_fetch_assoc($wynik)) { ?>

    <h3><?php echo $notatka['tytul']; ?></h3>

    <p><?php echo $notatka['tresc']; ?></p>

    <small><?php echo $notatka['data_dodania']; ?></small>

    <br><br>

    <a href="index.php?usun=<?php echo $notatka['id']; ?>">Usuń</a>

    <a href="index.php?edytuj=<?php echo $notatka['id']; ?>">Edytuj</a>

    <hr>

<?php } ?>

<?php
if (isset($_GET['edytuj'])) {

    $id = $_GET['edytuj'];

    $wynik = mysqli_query($conn, "SELECT * FROM notatki WHERE id=$id");

    $notatka = mysqli_fetch_assoc($wynik);
?>

<h2>Edytuj notatkę</h2>

<form method="POST">

    <input type="hidden" name="id" value="<?php echo $notatka['id']; ?>">

    <input type="text" name="tytul"
    value="<?php echo $notatka['tytul']; ?>" required>

    <br><br>

    <textarea name="tresc" required><?php echo $notatka['tresc']; ?></textarea>

    <br><br>

    <button type="submit" name="zapisz">Zapisz zmiany</button>

</form>

<?php } ?>

</body>
</html>
