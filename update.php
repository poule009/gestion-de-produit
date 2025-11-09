  <?php
   include 'db.php';
  
   if( isset($_POST['nom']) && !empty($_POST['nom'])
    &&
   ( isset($_POST['id']) && !empty($_POST['id']))
    && 
    isset($_POST['prix']) && !empty($_POST['prix'])
    &&  
    isset($_POST['descriptions']) && !empty($_POST['descriptions'])){
 $id=strip_tags($_POST['id']);
 $nomproduit=strip_tags($_POST['nom']);
 $prix=strip_tags($_POST['prix']);
 $descriptions=strip_tags($_POST['descriptions']);

$sql = "UPDATE produite SET nom=:nom, prix=:prix, descriptions=:descriptions where id=:id";
$query = $db->prepare($sql);
$query->bindValue(':nom', $nomproduit, PDO::PARAM_STR);
$query->bindValue(':prix', $prix, PDO::PARAM_STR);
$query->bindValue(':descriptions', $descriptions, PDO::PARAM_STR);
$query->bindValue(':id', $id, PDO::PARAM_INT);
$query->execute();
header('Location: index.php');
}

    ?>
