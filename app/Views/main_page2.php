<?= $this->extend("layout/template");?>   // view je zabalené do šablony

<?=$this->section("content");?>  
<?= anchor("page" , "První stránka"); ?>
<?= anchor("page2" , "Druhá stránka");?>


    <?php
    $imageProperties = array(
      'src' => 'images/p.webp',
      'class' => 'img-fluid'
    );
    echo img($imageProperties);
    img('images/p.webp')?>

<?=$this->endsection();?>  


