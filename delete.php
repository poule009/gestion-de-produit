  <?php
    include 'db.php';
    
    
  if(isset($_GET['id']) &&!empty($_GET['id'])){
    $id=strip_tags($_GET['id']);
    $sql="DELETE FROM produite WHERE id=:id";
    $query=$db->prepare($sql);
    $query->bindValue(':id',$id,PDO::PARAM_INT);
    $query->execute();
    header('Location: index.php');

  }
    ?>