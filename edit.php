<?php require 'db.php'; ?>
<?php
$id=$_GET['id'];
$sth=$dbh->prepare("SELECT * FROM `100` WHERE id=?");
$sth->execute([$id]);
$data=$sth->fetch();
if(!$data) die("Introuvable");

$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $pays=strtoupper($_POST['pays']);
    if(!preg_match('/^[A-Z]{3}$/',$pays)) $errors[]="Pays invalide.";
    if(!is_numeric($_POST['temps'])) $errors[]="Temps invalide.";
    if(empty($errors)){
        $sth=$dbh->prepare("UPDATE `100` SET nom=?,pays=?,course=?,temps=? WHERE id=?");
        $sth->execute([$_POST['nom'],$pays,$_POST['course'],$_POST['temps'],$id]);
        header("Location: index.php"); exit;
    }
}
?>
<h2>Modifier</h2>
<?php foreach($errors as $e) echo "<p style='color:red'>$e</p>"; ?>
<form method="POST">
Nom: <input name="nom" value="<?= $data['nom'] ?>"><br>
Pays: <input name="pays" value="<?= $data['pays'] ?>"><br>
Course: <input name="course" value="<?= $data['course'] ?>"><br>
Temps: <input name="temps" value="<?= $data['temps'] ?>"><br>
<button>Enregistrer</button>
</form>