<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?=$this->include("layout/assets-css");?> 
</head>
<body>
    <?=$this->include("layout/assets-js");?> 
    <!-- načítání JS, stejné pro všechny stránky -->

    <!-- ✅ Navbar nahoře -->
    <?=$this->include("layout/navbar");?>    

    <!-- ✅ Hlavní obsah -->
    <div class="container mt-4">
        <?=$this->renderSection("content");?>  
        <!-- dynamický obsah – mění se podle stránky -->
    </div>

</body>
</html>
