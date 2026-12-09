
<?php
$pageTitle = "Rreth nesh";
include "includes/header.php";
?>

<style>
.about-hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 55px;
    padding: 80px 9%;
    background: #f8f5ef;
}

.about-image img {
    width: 100%;
    height: 450px;
    object-fit: cover;
    border-radius: 6px;
}

.about-content .about-label {
    color: #b58b5d;
    letter-spacing: 4px;
    font-size: 11px;
    font-weight: bold;
}

.about-content h1 {
    font: 48px/1.2 'Playfair Display', serif;
    color: #493326;
    margin: 20px 0;
}

.about-content p {
    color: #93877c;
    font-size: 14px;
    line-height: 2;
    margin-bottom: 28px;
}

.about-btn {
    display: inline-block;
    background: #493326;
    color: white;
    padding: 15px 25px;
    border-radius: 4px;
    font-size: 12px;
    transition: .3s;
}

.about-btn:hover {
    background: #b58b5d;
    transform: translateY(-3px);
}

.about-values {
    padding: 85px 8%;
    background: white;
}

.about-heading {
    text-align: center;
    margin-bottom: 45px;
}

.about-heading span {
    color: #b58b5d;
    font-size: 11px;
    letter-spacing: 4px;
}

.about-heading h2 {
    font: 40px 'Playfair Display', serif;
    color: #493326;
    margin: 15px 0;
}

.about-heading p {
    color: #93877c;
    font-size: 14px;
}

.about-cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.about-card {
    background: #f8f5ef;
    text-align: center;
    padding: 40px 25px;
    border: 1px solid #eee5dc;
    border-radius: 7px;
    transition: .3s;
}

.about-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 15px 35px #00000012;
}

.about-card .about-icon {
    font-size: 38px;
}

.about-card h3 {
    font: 21px 'Playfair Display', serif;
    color: #493326;
    margin: 18px 0 12px;
}

.about-card p {
    font-size: 13px;
    color: #93877c;
    line-height: 1.8;
}

.about-mission {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 55px;
    padding: 85px 9%;
    background: #f0ebe3;
}

.about-mission img {
    width: 100%;
    height: 370px;
    object-fit: cover;
    border-radius: 6px;
}

.about-mission span {
    color: #b58b5d;
    font-size: 11px;
    letter-spacing: 4px;
}

.about-mission h2 {
    font: 38px/1.3 'Playfair Display', serif;
    color: #493326;
    margin: 18px 0;
}

.about-mission p {
    color: #93877c;
    font-size: 14px;
    line-height: 2;
    margin-bottom: 25px;
}

.about-end {
    text-align: center;
    padding: 75px 20px;
    background: white;
}

.about-end h2 {
    font: 35px 'Playfair Display', serif;
    color: #493326;
    margin-bottom: 15px;
}

.about-end p {
    color: #93877c;
    font-size: 14px;
    margin-bottom: 25px;
}

@media(max-width: 750px) {
    .about-hero,
    .about-mission {
        grid-template-columns: 1fr;
        padding: 50px 6%;
        gap: 30px;
    }

    .about-image img {
        height: 300px;
    }

    .about-content h1 {
        font-size: 37px;
    }

    .about-cards {
        grid-template-columns: 1fr;
    }

    .about-heading h2 {
        font-size: 32px;
    }

    .about-mission h2 {
        font-size: 32px;
    }

    .about-mission img {
        height: 280px;
    }
}
</style>

<!-- ABOUT HERO -->

<section class="about-hero">

    <div class="about-image">
        <img
            src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=1000"
            alt="Biblioteka jonë"
        >
    </div>

    <div class="about-content">

        <span class="about-label">HISTORIA JONË</span>

        <h1>Çdo libër hap një botë të re.</h1>

        <p>
            Mirë se vini në Pages & Puree!

            Ne jemi një librari e krijuar për të gjithë
            ata që duan të lexojnë, të mësojnë dhe të
            zbulojnë histori të reja.

            Besojmë se çdo libër përmban një botë të veçantë
            dhe çdo lexues meriton ta zbulojë atë.
        </p>

        <a href="books.php" class="about-btn">
            Zbulo librat →
        </a>

    </div>

</section>

<!-- OUR VALUES -->

<section class="about-values">

    <div class="about-heading">
        <span>VLERAT TONA</span>
        <h2>Pse të na zgjidhni ne?</h2>
        <p>Dashuria për librat është ajo që na bashkon.</p>
    </div>

    <div class="about-cards">

        <div class="about-card">
            <div class="about-icon">📚</div>
            <h3>Koleksion i pasur</h3>
            <p>
                Kemi libra të kategorive të ndryshme
                për çdo shije dhe interes.
            </p>
        </div>

        <div class="about-card">
            <div class="about-icon">✨</div>
            <h3>Histori të veçanta</h3>
            <p>
                Zbuloni autorë frymëzues dhe histori
                që mbeten gjatë në kujtesë.
            </p>
        </div>

        <div class="about-card">
            <div class="about-icon">❤️</div>
            <h3>Për çdo lexues</h3>
            <p>
                Një hapësirë e krijuar për të gjithë
                dashamirësit e librave.
            </p>
        </div>

    </div>

</section>

<!-- OUR MISSION -->

<section class="about-mission">

    <div>

        <span>MISIONI YNË</span>

        <h2>Lexo, zbulo dhe frymëzohu.</h2>

        <p>
            Misioni ynë është t'i afrojmë njerëzit
            me librat dhe të krijojmë një përvojë
            të bukur për çdo lexues.

            Ne besojmë se leximi hap dyer të reja,
            zhvillon imagjinatën dhe na ndihmon
            të shohim botën nga këndvështrime të ndryshme.
        </p>

        <a href="books.php" class="about-btn">
            Eksploro koleksionin →
        </a>

    </div>

    <img
        src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=1000"
        alt="Libra dhe lexim"
    >

</section>

<!-- END SECTION -->

<section class="about-end">

    <h2>Pages & Puree.</h2>

    <p>
        Çdo libër është një udhëtim.
        Gjej udhëtimin tënd të radhës me ne.
    </p>

    <a href="books.php" class="about-btn">
        Shiko të gjithë librat →
    </a>

</section>

<?php include "includes/footer.php"; ?>
