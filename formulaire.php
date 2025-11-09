   <?php
   include 'db.php';
   include 'header.php';
   include_once 'nav.php';
   if( isset($_POST['nom']) && !empty($_POST['nom'])
    && isset($_POST['prix']) && !empty($_POST['prix'])
 && isset($_POST['descriptions']) && !empty($_POST['descriptions'])){
 $nomproduit=strip_tags($_POST['nom']);
 $prix=strip_tags($_POST['prix']);
 $descriptions=strip_tags($_POST['descriptions']);

$sql = "INSERT INTO produite (nom, prix, descriptions) VALUES (:nom, :prix, :descriptions)"; 
$query = $db->prepare($sql);
$query->bindValue(':nom', $nomproduit, PDO::PARAM_STR);
$query->bindValue(':prix', $prix, PDO::PARAM_STR);
$query->bindValue(':descriptions', $descriptions, PDO::PARAM_STR);
$query->execute();
header('Location: index.php');
}

    ?>

<div class="col-6 mx-auto">
    <div class="card m-5 shadow-lg p-3 mb-5 bg-body-tertiary rounded">
        
<form class="m-5" method="POST" >
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nom</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom">
    
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">prix</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name="prix">
  </div>
   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">description</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name="descriptions">
  </div>
  <button type="submit" class="btn btn-primary">Ajouter</button>
</form>
    </div>
</div>