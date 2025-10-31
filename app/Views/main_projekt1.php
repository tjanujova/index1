<?= $this->extend("layout/template");?> 
<?=$this->section("content");?> 

    <!-- Header -->
    <header class="position-relative text-white text-center" style="background-image: url(images/hostetinstezka.webp); background-size: cover; background-position: center; padding: 80px 0;">
        <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.4);"></div>
        <div class="container position-relative">
            <h1 class="display-3 fw-bold">Zajímavosti Hostětína</h1>
        </div>
    </header>

    

    <!-- Hlavní obsah -->
    <div class="container py-5">
        <h2 class="text-center mb-4">Co stojí za návštěvu?</h2>
        <div class="row">
            <!-- Kořenová čistírna -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/veronica.webp" class="card-img-top" alt="Kořenová čistírna">
                    <div class="card-body">
                        <h5 class="card-title">Kořenová čistírna</h5>
                        <p class="card-text">Ekologická čistírna odpadních vod, která využívá sílu rostlin a mikroorganismů k čištění vody.</p>
                        <a href="https://hostetin.veronica.cz/" class="btn btn-success" target="_blank">Více informací</a>
                    </div>
                </div>
            </div>

            <!-- Přírodní sady -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/hostetinstezka.webp" class="card-img-top" alt="Přírodní sady">
                    <div class="card-body">
                        <h5 class="card-title">Přírodní sady</h5>
                        <p class="card-text">Hostětín se pyšní krásnými ovocnými sady plnými starých odrůd jabloní a hrušní.</p>
                        <a href="https://www.bilekarpaty.cz/" class="btn btn-success" target="_blank">Zjistit více</a>
                    </div>
                </div>
            </div>

            <!-- Naučná stezka -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/hostetin1.webp" class="card-img-top" alt="Naučná stezka">
                    <div class="card-body">
                        <h5 class="card-title">Naučná stezka</h5>
                        <p class="card-text">Vydejte se na naučnou stezku Hostětínem a objevte ekologické projekty a přírodní krásy.</p>
                        <a href="https://www.naucne-stezky.cz/" class="btn btn-success" target="_blank">Mapa stezky</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Tradiční sušárna ovoce -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/hostetin2.webp" class="card-img-top" alt="Sušárna ovoce">
                    <div class="card-body">
                        <h5 class="card-title">Tradiční sušárna ovoce</h5>
                        <p class="card-text">Historická sušárna ovoce, kde se tradičním způsobem suší jablka a švestky.</p>
                        <a href="https://www.tradicnisusarny.cz/" class="btn btn-success" target="_blank">Více o sušení</a>
                    </div>
                </div>
            </div>

            <!-- Biofarma -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/hostetin3.webp" class="card-img-top" alt="Biofarma Hostětín">
                    <div class="card-body">
                        <h5 class="card-title">Biofarma Hostětín</h5>
                        <p class="card-text">Místní biofarma nabízí čerstvé a zdravé potraviny přímo od farmáře.</p>
                        <a href="https://www.biofarma.cz/" class="btn btn-success" target="_blank">Navštívit farmu</a>
                    </div>
                </div>
            </div>

            <!-- Dřevěné sochy -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="images/hody.webp" class="card-img-top" alt="Dřevěné sochy">
                    <div class="card-body">
                        <h5 class="card-title">Dřevěné sochy</h5>
                        <p class="card-text">Unikátní umělecké sochy v přírodě vytvořené místními řezbáři.</p>
                        <a href="https://www.drevenesocharstvi.cz/" class="btn btn-success" target="_blank">Více o sochách</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center p-4 bg-dark text-white">
        <p>&copy; 2025 Hostětín - Všechna práva vyhrazena.</p>
    </footer>

    <?=$this->endsection();?>  

</body>
</html>
