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


<!-- From Uiverse.io by Smit-Prajapati --> 
<div class="parent mx-auto">
  <div class="card">
      <div class="content-box">
          <span class="card-title"><?=$produit['nom']; ?></span>
          <p class="card-content">
              <?=$produit['descriptions']; ?>
             <span style="color: rgba(199, 89, 45, 1); font-size: 20px; font-weight: 900;"> <?=$produit['prix']; ?></span>
          </p>
          <span class="see-more">See More</span>
      </div>
      <div class="date-box">
          <span class="month">num</span>
          <span class="date"><?=$produit['id']; ?></span>
      </div>
  </div>
</div>