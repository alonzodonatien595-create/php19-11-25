<?php require 'db.php'; ?>
<?php
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pays = strtoupper($_POST['pays']);
    if (!preg_match('/^[A-Z]{3}$/', $pays)) $errors[]="Le pays doit contenir 3 lettres majuscules.";
    if (!is_numeric($_POST['temps'])) $errors[]="Le temps doit être un nombre.";

    if (empty($errors)) {
        $sth=$dbh->prepare("INSERT INTO `100` (`nom`,`pays`,`course`,`temps`) VALUES (:nom,:pays,:course,:temps)");
        $sth->execute([
            'nom'=>$_POST['nom'],
            'pays'=>$pays,
            'course'=>$_POST['course'],
            'temps'=>$_POST['temps']
        ]);
        header("Location: index.php"); exit;
    }
}
?>
<h2>Ajouter un résultat</h2>
<?php foreach($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
<form method="POST">
Nom : <input name="nom" required><br>
Pays : <input name="pays" maxlength="3" required><br>
Course :
<select name="course">
<?php
$courses=$dbh->query("SELECT DISTINCT course FROM `100`")->fetchAll();
foreach($courses as $c) echo "<option>{$c['course']}</option>";
?>
</select><br>
Temps : <input type="number" step="0.01" name="temps"><br>
<button>Ajouter</button>
</form>