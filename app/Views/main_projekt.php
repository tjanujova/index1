<?= $this->extend("layout/template");?> 
<?=$this->section("content");?> 
    

    <!-- Úvodní sekce -->
    <section id="uvod" class="container py-5">
        <h2>Vítejte v Hostětíně</h2>
        <p>Hostětín je malá ekologická vesnice, která se nachází ve Zlínském kraji. Je známá svými inovativními ekologickými projekty, které spojují udržitelnost s moderními technologiemi. Naším cílem je vytvářet prostor, kde je příroda a technologie v harmonii.</p>
        <p>Obec je domovem mnoha zajímavých projektů, jako jsou solární panely, ekologické centrum Veronica, moštárna a mnoho dalších iniciativ zaměřených na ochranu přírody a udržitelnost.</p>
        <p>Navštivte nás a objevte, jak žít v souladu s přírodou!</p>
    </section>

    <!-- Zajímavosti - klikací karty -->
    <section id="zajimavosti" class="container py-5 bg-light">
        <h2 class="text-center">Co dělá Hostětín jedinečným?</h2>
        <div class="row">
            <!-- Karta: Ekologické centrum -->
            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm">
                    <a href="images/hostetin1.webp">
                        <img src="images/hostetin1.webp" class="card-img-top" alt="Ekologické centrum Veronica">
                    </a>
                    <div class="card-body text-center">
                        <h5 class="card-title">Ekologické centrum Veronica</h5>
                        <p class="card-text">Veronica je ekologické centrum zaměřené na udržitelnost.</p>
                        <a href="centrum.html" class="btn btn-success">Více informací</a>
                    </div>
                </div>
            </div>

            <!-- Karta: Solární panely -->
            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm">
                    <a href="images/solarnipanely.webp">
                        <img src="images/solarnipanely.webp" class="card-img-top" alt="Solární panely">
                    </a>
                    <div class="card-body text-center">
                        <h5 class="card-title">Solární panely</h5>
                        <p class="card-text">Hostětín efektivně využívá obnovitelné zdroje energie.</p>
                        <a href="solarni-panely.html" class="btn btn-success">Více informací</a>
                    </div>
                </div>
            </div>

            <!-- Karta: Moštárna -->
            <div class="col-12 col-md-4 mb-4">
                <div class="card shadow-sm">
                    <a href="images/mo.webp">
                        <img src="images/mo.webp" class="card-img-top" alt="Moštárna">
                    </a>
                    <div class="card-body text-center">
                        <h5 class="card-title">Moštárna</h5>
                        <p class="card-text">Tradiční domácí moštárna vyrábí kvalitní jablečný mošt.</p>
                        <a href="mostarna.html" class="btn btn-success">Více informací</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Závěrečná sekce -->
    <section class="container py-5 text-center">
        <h2>Navštivte nás a zjistěte více</h2>
        <p>Hostětín je místem, které byste měli navštívit, pokud hledáte inspiraci pro ekologický životní styl.</p>
        <a href="http://www.hostetin.cz/fotogalerie%2Droku%2D2019/gs-1118/p1=1718" class="btn btn-success btn-lg">Kontaktujte nás</a>
    </section>

    <!-- Karta pro Centrum udržitelného rozvoje -->
    <section class="container py-5">
        <div class="card mb-4">
            <div class="row no-gutters">
                <div class="col-md-4">
                    <img src="images/advent.webp" class="card-img" alt="Centrum udržitelného rozvoje">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">Centrum udržitelného rozvoje</h5>
                        <p class="card-text">Hostětín se zaměřuje na podporu udržitelného rozvoje a vytváření modelových projektů pro ekologicky šetrnou budoucnost.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Závěrečná sekce -->
    <section class="container py-5 text-center">
        <h2>Navštivte nás a zjistěte více</h2>
        <p>Hostětín je místem, které byste měli navštívit, pokud hledáte inspiraci pro ekologický životní styl. Přijďte a uvidíte na vlastní oči, jak se příroda a technologie mohou spojit v dokonalé harmonii!</p>
        <a href="http://www.hostetin.cz/fotogalerie%2Droku%2D2019/gs-1118/p1=1718" class="btn btn-success btn-lg">Kontaktujte nás</a>
    </section>

    <!-- Footer -->
    <footer class="text-center p-4 bg-dark text-white">
        <p>&copy; 2025 Hostětín - Všechna práva vyhrazena.</p>
        <a href="dokumentace_WEB_zaverniProjekt.pdf">Dokumentace</a>
    </footer>

    <?=$this->endsection();?>  

</body>
</html>
