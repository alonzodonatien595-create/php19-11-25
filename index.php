<?php require 'db.php'; ?>
<?php
$search=$_GET['search']??"";
$perPage=10;
$page=isset($_GET['page'])?intval($_GET['page']):1;
$offset=($page-1)*$perPage;

$sql="SELECT * FROM `100` WHERE nom LIKE :s ORDER BY course, temps ASC LIMIT :l OFFSET :o";
$sth=$dbh->prepare($sql);
$sth->bindValue(':s', "%$search%");
$sth->bindValue(':l', $perPage, PDO::PARAM_INT);
$sth->bindValue(':o', $offset, PDO::PARAM_INT);
$sth->execute();
$res=$sth->fetchAll();

$total=$dbh->query("SELECT COUNT(*) FROM `100`")->fetchColumn();
$pages=ceil($total/$perPage);
?>
<a href="add.php">Ajouter un résultat</a>
<form><input name="search" value="<?= $search ?>"><button>OK</button></form>
<table border=1>
<tr><th>Nom</th><th>Pays</th><th>Course</th><th>Temps</th><th>Classement</th><th>Modifier</th></tr>
<?php
$rankCourse=[];
foreach($res as $r){
    if(!isset($rankCourse[$r['course']])) $rankCourse[$r['course']]=1;
    $rank=$rankCourse[$r['course']]++;
    echo "<tr>
    <td>{$r['nom']}</td>
    <td>{$r['pays']}</td>
    <td>{$r['course']}</td>
    <td>{$r['temps']}</td>
    <td>$rank</td>
    <td><a href='edit.php?id={$r['id']}'>Modifier</a></td>
    </tr>";
}
?>
</table>
<?php for($i=1;$i<=$pages;$i++) echo "<a href='?page=$i&search=$search'>$i </a>"; ?>