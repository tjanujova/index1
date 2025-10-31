<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    

    <!-- Navigační položky -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav">

        <li class="nav-item">
          <?= anchor("projekt", "Domů", ["class" => "nav-link"]) ?>
        </li>

        <li class="nav-item">
          <?= anchor("projekt1", "Zajímavosti", ["class" => "nav-link"]) ?>
        </li>

        <li class="nav-item">
          <?= anchor("projekt2", "Galerie", ["class" => "nav-link"]) ?>
        </li>

        <li class="nav-item">
          <?= anchor("projekt3", "Kontakty", ["class" => "nav-link"]) ?>
        </li>

      </ul>
    </div>
  </div>
</nav>
