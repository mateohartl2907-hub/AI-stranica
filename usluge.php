
<?php
require_once "dijelovi/funkcije.php";
?>



<?php
define("PDV", 0.25);

$usluge = [
    [
        "naziv" => "Procjena rizika",
        "opis" => "Analiza sigurnosnih prijetnji i ranjivosti sustava.",
        "cijena" => 450
    ],
    [
        "naziv" => "Sigurnosna analiza",
        "opis" => "Detaljno testiranje mreže i aplikacija.",
        "cijena" => 1280
    ],
    [
        "naziv" => "Edukacija zaposlenika",
        "opis" => "Radionica o prepoznavanju phishing napada i zaštiti podataka.",
        "cijena" => 300
    ]
    
];

$ukupnoSve = 0;
?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Naziv</th>
            <th>Opis</th>
            <th>Cijena bez PDV-a</th>
            <th>PDV (25%)</th>
            <th>Ukupno s PDV-om</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usluge as $usluga): ?>
            <?php
                $iznosPdv = $usluga["cijena"] * PDV;
                $ukupno = $usluga["cijena"] + $iznosPdv;
                $ukupnoSve += $ukupno;
            ?>
            <tr>
                <td><?= $usluga["naziv"] ?></td>
                <td><?= $usluga["opis"] ?></td>
                <td><?= number_format($usluga["cijena"], 2, ",", ".") ?> €</td>
                <td><?= number_format($iznosPdv, 2, ",", ".") ?> €</td>
                <td><?= number_format($ukupno, 2, ",", ".") ?> €</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p>Ukupna cijena svih usluga (s PDV-om): <strong><?= number_format($ukupnoSve, 2, ",", ".") ?> €</strong></p>
<p>Ukupan broj usluga: <strong><?= count($usluge) ?></strong></p>

<?php
const PDV = 0.25;

// Nazivi i cijene usluga bez PDV-a
$usluga1_naziv = "Procjena rizika";
$usluga1_cijena = 450;

$usluga2_naziv = "Sigurnosna analiza";
$usluga2_cijena = 1280;

$usluga3_naziv = "Edukacija zaposlenika";
$usluga3_cijena = 300;

// Izračun iznosa PDV-a i ukupne cijene za svaku uslugu
$usluga1_pdv = $usluga1_cijena * PDV;
$usluga1_ukupno = $usluga1_cijena + $usluga1_pdv;

$usluga2_pdv = $usluga2_cijena * PDV;
$usluga2_ukupno = $usluga2_cijena + $usluga2_pdv;

$usluga3_pdv = $usluga3_cijena * PDV;
$usluga3_ukupno = $usluga3_cijena + $usluga3_pdv;
?>

<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Usluge — STRAŽA</title>
<meta name="description" content="Pregled usluga STRAŽE: penetracijsko testiranje, sigurnosni audit, edukacija zaposlenika, savjetovanje i cjenik.">
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;600;700&family=Work+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<table>
        <tr>
            <th>Usluga</th>
            <th>Bez PDV-a</th>
            <th>PDV</th>
            <th>Ukupno</th>
        </tr>
        <tr>
            <td><?php echo $usluga1_naziv; ?></td>
            <td><?php echo number_format($usluga1_cijena, 2, ',', '.') . ' €'; ?></td>
            <td><?php echo number_format($usluga1_pdv, 2, ',', '.') . ' €'; ?></td>
            <td><?php echo number_format($usluga1_ukupno, 2, ',', '.') . ' €'; ?></td>
        </tr>
        <tr>
            <td><?php echo $usluga2_naziv; ?></td>
            <td><?php echo number_format($usluga2_cijena, 2, ',', '.') . ' €'; ?></td>
            <td><?php echo number_format($usluga2_pdv, 2, ',', '.') . ' €'; ?></td>
            <td><?php echo number_format($usluga2_ukupno, 2, ',', '.') . ' €'; ?></td>
        </tr>
        <tr>
            <td><?php echo $usluga3_naziv; ?></td>
            <td><?php echo number_format($usluga3_cijena, 2, ',', '.') . ' €'; ?></td>
            <td><?php echo number_format($usluga3_pdv, 2, ',', '.') . ' €'; ?></td>
            <td><?php echo number_format($usluga3_ukupno, 2, ',', '.') . ' €'; ?></td>
        </tr>
    </table>

    <p>Cijene ažurirane: <?php echo date('d.m.Y.'); ?></p>


  <a class="skip-link" href="#glavni-sadrzaj">Preskoči na glavni sadržaj</a>
  <header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.php">
        <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <circle cx="60" cy="60" r="54" stroke="currentColor" stroke-width="2"/>
  <circle cx="60" cy="60" r="45" stroke="currentColor" stroke-width="1" stroke-dasharray="1 5"/>
  <rect x="48" y="52" width="24" height="19" rx="1" stroke="currentColor" stroke-width="2.2"/>
  <path d="M52 52v-6a8 8 0 0 1 16 0v6" stroke="currentColor" stroke-width="2.2"/>
  <circle cx="60" cy="61" r="2" fill="currentColor"/>
  <text x="60" y="90" text-anchor="middle" font-family="'Roboto Slab', serif" font-size="10" font-weight="700" letter-spacing="1.5" fill="currentColor">STRAŽA</text>
</svg>
        <span>STRAŽA</span>
      </a>
      <nav class="main-nav" aria-label="Glavna navigacija">
        <div class="wrap">
          <ul>
          <li><a href="index.php">Početna</a></li>
          <li><a href="o-nama.php">O nama</a></li>
          <li><a href="usluge.php" aria-current="page">Usluge</a></li>
          <li><a href="novosti.php">Novosti</a></li>
          <li><a href="kontakt.php">Kontakt</a></li>
          </ul>
        </div>
      </nav>
      <div class="header-actions">
        <a class="btn btn-ghost btn-sm" href="kontakt.php">Zatražite ponudu</a>
        <button class="nav-toggle" aria-label="Otvori navigaciju" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M2 5H18M2 10H18M2 15H18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        </button>
      </div>
    </div>
  </header>
  <main id="glavni-sadrzaj">
    <div class="page-intro">
      <div class="wrap">
        <p class="breadcrumb"><a href="index.php">Početna</a> / Usluge</p>
        <h1>Usluge prilagođene stvarnim rizicima vaše tvrtke</h1>
        <p class="lede" style="max-width:70ch;">Bilo da vam treba jednokratna provjera prije lansiranja proizvoda ili kontinuiran nadzor cijele infrastrukture, birate opseg koji odgovara vašim potrebama i proračunu.</p>
      </div>
    </div>

    <section>
      <div class="wrap">
      <div class="service-detail" id="pentest">
        <div>
          <span class="file-tag">Usluga 01</span>
          <h2>Penetracijsko testiranje</h2>
          <p class="lede">Simuliramo stvarni napad na vaše sustave kako bismo pronašli propuste prije napadača.</p>
          <p><a class="btn btn-outline btn-sm" href="kontakt.php">Zatražite ponudu za ovu uslugu</a></p>
        </div>
        <dl>
          <dt>Za koga je namijenjena</dt>
          <dd>Tvrtke koje razvijaju ili održavaju web aplikacije, mobilne aplikacije, API-je ili internu mrežnu infrastrukturu.</dd>
          <dt>Koji problem rješava</dt>
          <dd>Ranjivosti u kodu, konfiguraciji i mrežnoj arhitekturi koje mogu poslužiti za neovlašteni pristup, krađu podataka ili prekid poslovanja.</dd>
          <dt>Što dobivate</dt>
          <dd>Detaljan izvještaj s razinama rizika, konkretnim koracima za saniranje i retestiranjem nakon ispravaka.</dd>
        </dl>
      </div>
      <div class="service-detail" id="audit">
        <div>
          <span class="file-tag">Usluga 02</span>
          <h2>Sigurnosni audit i procjena rizika</h2>
          <p class="lede">Sveobuhvatna analiza sigurnosnog stanja tvrtke — od infrastrukture do internih procesa.</p>
          <p><a class="btn btn-outline btn-sm" href="kontakt.php">Zatražite ponudu za ovu uslugu</a></p>
        </div>
        <dl>
          <dt>Za koga je namijenjena</dt>
          <dd>Tvrtke koje žele objektivnu sliku svoje sigurnosne zrelosti ili se pripremaju za certifikaciju.</dd>
          <dt>Koji problem rješava</dt>
          <dd>Nedostatak preglednosti nad rizicima, nejasne odgovornosti i sigurnosne odluke donesene bez podataka.</dd>
          <dt>Što dobivate</dt>
          <dd>Jasna mapa rizika po prioritetu, prilagođena preporuka i plan poboljšanja usklađen s poslovnim ciljevima.</dd>
        </dl>
      </div>
      <div class="service-detail" id="edukacija">
        <div>
          <span class="file-tag">Usluga 03</span>
          <h2>Edukacija zaposlenika</h2>
          <p class="lede">Praktične radionice koje zaposlenike uče prepoznati phishing, socijalni inženjering i druge prijetnje.</p>
          <p><a class="btn btn-outline btn-sm" href="kontakt.php">Zatražite ponudu za ovu uslugu</a></p>
        </div>
        <dl>
          <dt>Za koga je namijenjena</dt>
          <dd>Tvrtke svih veličina — najveći sigurnosni rizik su, statistički, ljudi, ne tehnologija.</dd>
          <dt>Koji problem rješava</dt>
          <dd>Zaposlenici koji nesvjesno otvaraju vrata napadačima kroz phishing e-mailove, slabe lozinke ili nesigurno rukovanje podacima.</dd>
          <dt>Što dobivate</dt>
          <dd>Mjerljivo smanjenje broja sigurnosnih incidenata uzrokovanih ljudskom pogreškom, uz certifikat o sudjelovanju.</dd>
        </dl>
      </div>
      <div class="service-detail" id="savjetovanje">
        <div>
          <span class="file-tag">Usluga 04</span>
          <h2>Sigurnosno savjetovanje i usklađenost</h2>
          <p class="lede">Pomažemo pri uvođenju ISO 27001, usklađivanju s GDPR-om i pripremi za NIS2 direktivu.</p>
          <p><a class="btn btn-outline btn-sm" href="kontakt.php">Zatražite ponudu za ovu uslugu</a></p>
        </div>
        <dl>
          <dt>Za koga je namijenjena</dt>
          <dd>Tvrtke koje moraju zadovoljiti regulatorne zahtjeve ili zahtjeve poslovnih partnera i investitora.</dd>
          <dt>Koji problem rješava</dt>
          <dd>Složeni i vremenski zahtjevni regulatorni zahtjevi bez internog stručnog znanja za njihovo tumačenje i provedbu.</dd>
          <dt>Što dobivate</dt>
          <dd>Jasan plan usklađivanja korak po korak, uz podršku tijekom cijelog procesa certifikacije ili revizije.</dd>
        </dl>
      </div>
      <div class="service-detail" id="incidenti">
        <div>
          <span class="file-tag">Usluga 05</span>
          <h2>Upravljanje incidentima i odgovor</h2>
          <p class="lede">Brz i strukturiran odgovor na sigurnosne incidente — od otkrivanja do sanacije i izvještavanja.</p>
          <p><a class="btn btn-outline btn-sm" href="kontakt.php">Zatražite ponudu za ovu uslugu</a></p>
        </div>
        <dl>
          <dt>Za koga je namijenjena</dt>
          <dd>Tvrtke koje su pogođene incidentom ili žele imati pripremljen plan prije nego što se on dogodi.</dd>
          <dt>Koji problem rješava</dt>
          <dd>Kaotičan i nekoordiniran odgovor na incident koji produljuje štetu i otežava komunikaciju s nadzornim tijelima.</dd>
          <dt>Što dobivate</dt>
          <dd>Ograničena šteta, jasna komunikacija prema dionicima i dokumentacija potrebna za regulatorne prijave.</dd>
        </dl>
      </div>
      <div class="service-detail" id="nadzor">
        <div>
          <span class="file-tag">Usluga 06</span>
          <h2>Implementacija i kontinuirani nadzor</h2>
          <p class="lede">Postavljamo sigurnosne mjere i pratimo vaše sustave kontinuirano, ne samo jednom godišnje.</p>
          <p><a class="btn btn-outline btn-sm" href="kontakt.php">Zatražite ponudu za ovu uslugu</a></p>
        </div>
        <dl>
          <dt>Za koga je namijenjena</dt>
          <dd>Tvrtke bez internog sigurnosnog tima koje trebaju pouzdan, stalan nadzor infrastrukture.</dd>
          <dt>Koji problem rješava</dt>
          <dd>Prijetnje se mijenjaju svakodnevno, dok se tradicionalne provjere rade jednom godišnje — u međuvremenu tvrtka ostaje izložena.</dd>
          <dt>Što dobivate</dt>
          <dd>Kontinuirano praćenje, rano otkrivanje anomalija i mjesečni izvještaji o sigurnosnom stanju.</dd>
        </dl>
      </div>
      </div>
    </section>

    <section id="cjenik">
      <div class="wrap">
        <span class="file-tag">Cjenik</span>
        <div class="section-head">
          <h2>Cjenik usluga</h2>
          <p>Okvirne cijene za tipičan opseg posla. Konačna cijena ovisi o veličini i složenosti sustava koji se provjerava.</p>
        </div>
        <table class="price-table">
          <caption class="vh">Cjenik usluga STRAŽE</caption>
          <thead>
            <tr>
              <th scope="col">Usluga</th>
              <th scope="col">Opseg</th>
              <th scope="col">Cijena</th>
            </tr>
          </thead>
          <tbody>
          <tr>
            <td><strong>Penetracijsko testiranje</strong></td>
            <td>Penetracijsko testiranje web aplikacije</td>
            <td class="price">od 1.200 €</td>
          </tr>
          <tr>
            <td><strong>Sigurnosni audit i procjena rizika</strong></td>
            <td>Sigurnosni audit za manju tvrtku (do 50 zaposlenika)</td>
            <td class="price">od 890 €</td>
          </tr>
          <tr>
            <td><strong>Edukacija zaposlenika</strong></td>
            <td>Edukacija za do 20 zaposlenika (pola dana)</td>
            <td class="price">650 €</td>
          </tr>
          <tr>
            <td><strong>Sigurnosno savjetovanje i usklađenost</strong></td>
            <td>Sigurnosno savjetovanje o usklađenosti</td>
            <td class="price">90 €/h</td>
          </tr>
          <tr>
            <td><strong>Upravljanje incidentima i odgovor</strong></td>
            <td>Odgovor na incident i forenzička analiza</td>
            <td class="price">na upit</td>
          </tr>
          <tr>
            <td><strong>Implementacija i kontinuirani nadzor</strong></td>
            <td>Kontinuirani sigurnosni nadzor (mjesečno)</td>
            <td class="price">na upit</td>
          </tr>
          </tbody>
        </table>
        <p class="price-note">Cijene ne uključuju PDV. Za usluge označene s „na upit” cijena se određuje prema opsegu i složenosti projekta — kontaktirajte nas za individualnu ponudu unutar 2 radna dana.</p>
      </div>
    </section>

    <?php
const CIJENA_PO_RACUNALU = 12;
const POPUST = 0.10;
const PRAG_POPUSTA = 20;
?>
<table>
    <tr><th>Broj računala</th><th>Mjesečno</th></tr>
<?php
for ($racunala = 5; $racunala <= 50; $racunala += 5) {
    $iznos = $racunala * CIJENA_PO_RACUNALU;
    $klasa = "";
    if ($racunala >= PRAG_POPUSTA) {
        $iznos = $iznos * (1 - POPUST);
        $klasa = ' class="popust"';
    }
    echo "<tr$klasa><td>$racunala</td><td>" . number_format($iznos, 2, ",", ".") . " €</td></tr>";
}
?>
</table>

<?php
require_once "dijelovi/funkcije.php";
?>

<?php foreach ($usluge as $usluga): ?>
    <div class="usluga">
        <h3><?php echo htmlspecialchars($usluga["naziv"]); ?></h3>
        <p>Bez PDV-a: <?php echo formatirajCijenu($usluga["cijena"]); ?></p>
        <p>S PDV-om: <?php echo formatirajCijenu(cijenaSPdv($usluga["cijena"])); ?></p>
    </div>
<?php endforeach; ?>

    <section class="cta-band">
      <div class="wrap">
        <h2>Niste sigurni koja vam usluga odgovara?</h2>
        <p>Opišite nam svoju situaciju — predložit ćemo najprikladnije rješenje, bez pritiska na kupnju.</p>
        <div class="hero-ctas">
          <a class="btn btn-primary" href="kontakt.php">Zatražite besplatnu konzultaciju</a>
        </div>
      </div>
    </section>

  </main>
  <footer class="site-footer">
    <div class="wrap">
      <div class="footer-grid">
        <div class="footer-col footer-brand">
          <a class="brand" href="index.php">
            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <circle cx="60" cy="60" r="54" stroke="currentColor" stroke-width="2"/>
  <circle cx="60" cy="60" r="45" stroke="currentColor" stroke-width="1" stroke-dasharray="1 5"/>
  <rect x="48" y="52" width="24" height="19" rx="1" stroke="currentColor" stroke-width="2.2"/>
  <path d="M52 52v-6a8 8 0 0 1 16 0v6" stroke="currentColor" stroke-width="2.2"/>
  <circle cx="60" cy="61" r="2" fill="currentColor"/>
  <text x="60" y="90" text-anchor="middle" font-family="'Roboto Slab', serif" font-size="10" font-weight="700" letter-spacing="1.5" fill="currentColor">STRAŽA</text>
</svg>
            <span>STRAŽA</span>
          </a>
          <p>Kibernetička i informacijska sigurnost za tvrtke koje ne žele prepustiti stvari slučaju. Zagreb, Hrvatska.</p>
        </div>
        <div class="footer-col">
          <h3>Stranice</h3>
          <ul>
            <li><a href="index.php">Početna</a></li>
            <li><a href="o-nama.php">O nama</a></li>
            <li><a href="usluge.php">Usluge</a></li>
            <li><a href="novosti.php">Novosti</a></li>
            <li><a href="kontakt.php">Kontakt</a></li>
            <li><a href="politika-privatnosti.php">Politika privatnosti</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h3>Kontakt</h3>
          <ul class="footer-contact">
            <li>Ilica 42, 10000 Zagreb</li>
            <li><a href="tel:+38512345678">+385 1 2345 678</a></li>
            <li><a href="mailto:info@straza-security.hr">info@straza-security.hr</a></li>
            <li>Pon–Pet, 8:00–16:00</li>
          </ul>
        </div>
        <div class="footer-col">
          <h3>Prijavite se na newsletter</h3>
          <p>Kratke, korisne obavijesti o prijetnjama i novim člancima. Bez spama.</p>
          <form class="newsletter-form" novalidate>
            <label class="vh" for="newsletter-email-services">E-mail adresa</label>
            <input type="email" id="newsletter-email-services" placeholder="vasa@email.hr" required>
            <button type="submit" class="btn btn-primary btn-sm">Prijava</button>
          </form>
          <p class="newsletter-success" role="status"></p>
          <p class="newsletter-note">Prijavom prihvaćate našu <a href="politika-privatnosti.php">politiku privatnosti</a>. Odjava je moguća u svakom trenutku.</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© 2026 STRAŽA d.o.o. Sva prava pridržana.</p>
        <div class="social-links">
          <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="STRAŽA na Facebooku"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M15 8.5h-2a1.5 1.5 0 0 0-1.5 1.5v2H15l-.4 2.5h-2.1V21h-2.6v-6.5H8V12h1.9v-2.3c0-2 1.2-3.2 3.1-3.2h2v2.5Z"/></svg></a>
          <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="STRAŽA na LinkedInu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 10.5V16M8 8v.01M12 16v-3.2c0-1.1.7-1.8 1.7-1.8 1 0 1.6.7 1.6 1.8V16"/></svg></a>
          <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="STRAŽA na Instagramu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="4" width="16" height="16" rx="4"/><circle cx="12" cy="12" r="3.2"/><circle cx="16.2" cy="7.8" r=".6" fill="currentColor" stroke="none"/></svg></a>
        </div>
      </div>
    </div>
  </footer>
  <script src="js/script.js"></script>



</body>
</html>
