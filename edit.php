 <?php
   include 'db.php';
   include 'header.php';
   include_once 'nav.php';

   if(isset($_GET['id']) &&!empty($_GET['id'])){
    $id=strip_tags($_GET['id']);
    $sql="SELECT * FROM produite WHERE id=:id";
    $query=$db->prepare($sql);
    $query->bindValue(':id',$id,PDO::PARAM_INT);
    $query->execute();
    $produit=$query->fetch(PDO::FETCH_ASSOC);
    if($produit){
  }else{
    echo" id manquant";
 
    header('Location: index.php');
  }

  }
    ?>
<div class="col-6 mx-auto">
    <div class="card m-5 shadow-lg p-3 mb-5 bg-body-tertiary rounded">
        
<form class="m-5" method="POST" action="update.php">
    <input type="hidden" name="id" value="<?=$produit['id']; ?>">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Nom</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="nom" value="<?=$produit['nom']; ?>">
    
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">prix</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name="prix" value="<?=$produit['prix']; ?>">
  </div>
   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">description</label>
    <input type="text" class="form-control" id="exampleInputPassword1" name="descriptions" value="<?=$produit['descriptions']; ?>">
  </div>
  <button type="submit" class="btn btn-primary">Modifier</button>
</form>
    </div>
</div>