<?php
$conn = new mysqli("localhost", "root", "", "valle_biblioteca");
if ($conn->connect_error) die("Errore connessione");

// 👉 INSERIMENTO LIBRO
if (isset($_POST['nuovo_libro'])) {
    $titolo = $_POST['titolo'] ?? '';
    $autore = $_POST['autore'] ?? 0;
    if (!empty($titolo) && $autore > 0) {
    $conn->query("INSERT INTO libri (titolo, id_autore) VALUES ('$titolo', $autore)");
    } else {
        echo "Errore: dati mancanti";
    }
}

// 👉 INSERIMENTO PRESTITO
if (isset($_POST['nuovo_prestito'])) {
    $libro = $_POST['libro'];
    $utente = $_POST['utente'];

    $conn->query("
        INSERT INTO prestiti (id_libro, id_utente, data_prestito)
        VALUES ($libro, $utente, NOW())
    ");
}

// 👉 RESTITUZIONE
if (isset($_GET['restituisci'])) {
    $id = $_GET['restituisci'];

    $conn->query("
        UPDATE prestiti 
        SET data_restituzione = NOW()
        WHERE id = $id
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Biblioteca</title>
</head>
<body>

<h1>📚 Dashboard Biblioteca</h1>

<hr>

<!-- 🔹 NUOVO LIBRO -->
<h2>Inserisci Nuovo Libro</h2>
<form method="POST">
    Titolo:
    <input type="text" name="titolo" required>

    Autore:
    <select name="autore">
        <?php
        $res = $conn->query("SELECT * FROM autori");
        while ($row = $res->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
    </select>

    <button type="submit" name="nuovo_libro">Inserisci</button>
</form>

<hr>

<!-- 🔹 NUOVO PRESTITO -->
<h2>Inserisci Prestito</h2>
<form method="POST">

    Libro:
    <select name="libro">
        <?php
        $res = $conn->query("SELECT * FROM libri");
        while ($row = $res->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['titolo']}</option>";
        }
        ?>
    </select>

    Utente:
    <select name="utente">
        <?php
        $res = $conn->query("SELECT * FROM utenti");
        while ($row = $res->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
    </select>

    <button type="submit" name="nuovo_prestito">Registra</button>
</form>

<hr>

<!-- 🔹 VISUALIZZA PRESTITI -->
<h2>Prestiti per Utente</h2>
<form method="GET">
    Utente:
    <select name="utente">
        <?php
        $res = $conn->query("SELECT * FROM utenti");
        while ($row = $res->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
    </select>

    <button type="submit">Visualizza</button>
</form>

<br>

<?php
if (isset($_GET['utente']) && is_numeric($_GET['utente'])) {
    $utente = (int) $_GET['utente'];

    $query = "
    SELECT prestiti.id, libri.titolo, data_restituzione
    FROM prestiti
    JOIN libri ON prestiti.id_libro = libri.id
    WHERE prestiti.id_utente = $utente
    ";

    $res = $conn->query($query);

    while ($row = $res->fetch_assoc()) {
        echo "<b>" . $row['titolo'] . "</b>";

        if ($row['data_restituzione'] == NULL) {
            echo " 
            <a href='dashboard.php?utente=$utente&restituisci=".$row['id']."'>
            [Restituisci]
            </a>";
        } else {
            echo " (restituito)";
        }

        echo "<br>";
    }
}
?>

</body>
</html>