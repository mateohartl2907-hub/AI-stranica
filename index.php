<?php
require_once "dijelovi/funkcije.php";
?>

<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>STRAŽA — Kibernetička i informacijska sigurnost</title>
<meta name="description" content="STRAŽA je hrvatska tvrtka za kibernetičku i informacijsku sigurnost: penetracijsko testiranje, sigurnosni auditi, edukacije i savjetovanje.">
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;600;700&family=Work+Sans:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
  <a class="skip-link" href="#glavni-sadrzaj">Preskoči na glavni sadržaj</a>
  
  <?php
 
 include "zaglavlje.php";


  
  ?>

<?php
// TSD-4RT | INICIJALI | 2026-12-08

$misljenja = [
    [
        "ime"   => "Marko K.",
        "tekst" => "Vrlo brza i profesionalna procjena sigurnosnih propusta.",
        "ocjena" => 5
    ],
    [
        "ime"   => "Ana M.",
        "tekst" => "Korisne preporuke i jasna komunikacija kroz cijeli proces.",
        "ocjena" => 4
    ],
    [
        "ime"   => "Ivan P.",
        "tekst" => "Dobro odrađen posao, uz mogućnost još detaljnijeg izvještaja.",
        "ocjena" => 4
    ]
];

$zbrojOcjena = 0;

foreach ($misljenja as $misljenje) {
    $zbrojOcjena += $misljenje["ocjena"];
    $zvjezdice = str_repeat("★", (int)$misljenje["ocjena"]);

    echo "<div>";
    echo "<strong>" . htmlspecialchars($misljenje["ime"]) . "</strong> ";
    echo "<span>" . $zvjezdice . " (" . $misljenje["ocjena"] . "/5)</span><br>";
    echo "<p>" . htmlspecialchars($misljenje["tekst"]) . "</p>";
    echo "</div><hr>";
}

$prosjek = count($misljenja) > 0 ? $zbrojOcjena / count($misljenja) : 0;
echo "<p><strong>Prosječna ocjena: " . number_format($prosjek, 1, ",", "") . "</strong></p>";
?>

  <main id="glavni-sadrzaj">
    <section class="hero">
      <div class="wrap hero-grid">
        <div>
          <div class="redaction"><span style="width:120px"></span><span style="width:90px"></span><span style="width:140px"></span></div>
          <span class="file-tag">DOSJE br. STR-2026-001</span>
          <p><?php echo pozdravPremaSatu((int) date("G")); ?></p>
          <h1>Štitimo ono što je vašoj tvrtki najvrjednije — prije nego što to netko drugi pokuša iskoristiti.</h1>
          <p class="lede">STRAŽA je hrvatska tvrtka za informacijsku i kibernetičku sigurnost. Provodimo penetracijska testiranja, sigurnosne audite i edukacije te pomažemo tvrtkama da postanu i ostanu sigurne — bez nepotrebnog stručnog žargona.</p>
          <div class="hero-ctas">
            <a class="btn btn-primary" href="kontakt.php">Zatražite besplatnu procjenu</a>
            <a class="btn btn-outline" href="usluge.php">Pogledajte usluge</a>
          </div>
          <div class="hero-stats">
            <div><strong>120+</strong><span>PROVEDENIH PROJEKATA</span></div>
            <div><strong>40+</strong><span>TVRTKI KOJE NAM VJERUJU</span></div>
            <div><strong>15</strong><span>GODINA ISKUSTVA</span></div>
          </div>
        </div>
        <div class="hero-stamp-wrap"><svg class="hero-stamp" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Pečat STRAŽA — ovjera sigurnosnog nadzora">
  <circle cx="100" cy="100" r="88" fill="none" stroke="currentColor" stroke-width="3"/>
  <circle cx="100" cy="100" r="74" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="1 7"/>
  <path d="M100 40 L100 160 M40 100 L160 100" stroke="currentColor" stroke-width=".5" opacity=".3"/>
  <rect x="78" y="88" width="44" height="32" fill="none" stroke="currentColor" stroke-width="3.5"/>
  <path d="M84 88 v-11 a16 16 0 0 1 32 0 v11" fill="none" stroke="currentColor" stroke-width="3.5"/>
  <circle cx="100" cy="104" r="3.5" fill="currentColor"/>
  <text x="100" y="150" text-anchor="middle" font-family="'Roboto Slab',serif" font-size="15" font-weight="700" letter-spacing="2" fill="currentColor">STRAŽA</text>
  <text x="100" y="165" text-anchor="middle" font-family="'IBM Plex Mono',monospace" font-size="8" letter-spacing="2" fill="currentColor">SIGURNOST · ZAGREB</text>
</svg></div>
      </div>
    </section>

    <div class="trust-strip">
      <div class="wrap">
        <p>Pristup usklađen sa standardima:</p>
        <ul class="trust-list">
          <li>ISO 27001</li>
          <li>GDPR</li>
          <li>NIS2 direktiva</li>
          <li>CIS Controls</li>
        </ul>
      </div>
    </div>

    <section id="usluge">
      <div class="wrap">
        <span class="file-tag">Popis 01</span>
        <div class="section-head">
          <h2>Usluge koje pokrivaju cijeli sigurnosni ciklus</h2>
          <p>Od jednokratne provjere do kontinuiranog nadzora — birate opseg koji odgovara vašoj tvrtki i proračunu.</p>
        </div>
        <div class="ledger-list">
      <div class="ledger-row">
        <span class="num">01</span>
        <h3>Penetracijsko testiranje</h3>
        <p>Simuliramo stvarni napad na vaše sustave kako bismo pronašli propuste prije napadača.</p>
        <a class="go" href="usluge.php#pentest">Detalji →</a>
      </div>
      <div class="ledger-row">
        <span class="num">02</span>
        <h3>Sigurnosni audit i procjena rizika</h3>
        <p>Sveobuhvatna analiza sigurnosnog stanja tvrtke — od infrastrukture do internih procesa.</p>
        <a class="go" href="usluge.php#audit">Detalji →</a>
      </div>
      <div class="ledger-row">
        <span class="num">03</span>
        <h3>Edukacija zaposlenika</h3>
        <p>Praktične radionice koje zaposlenike uče prepoznati phishing, socijalni inženjering i druge prijetnje.</p>
        <a class="go" href="usluge.php#edukacija">Detalji →</a>
      </div>
      <div class="ledger-row">
        <span class="num">04</span>
        <h3>Sigurnosno savjetovanje i usklađenost</h3>
        <p>Pomažemo pri uvođenju ISO 27001, usklađivanju s GDPR-om i pripremi za NIS2 direktivu.</p>
        <a class="go" href="usluge.php#savjetovanje">Detalji →</a>
      </div>
      <div class="ledger-row">
        <span class="num">05</span>
        <h3>Upravljanje incidentima i odgovor</h3>
        <p>Brz i strukturiran odgovor na sigurnosne incidente — od otkrivanja do sanacije i izvještavanja.</p>
        <a class="go" href="usluge.php#incidenti">Detalji →</a>
      </div>
      <div class="ledger-row">
        <span class="num">06</span>
        <h3>Implementacija i kontinuirani nadzor</h3>
        <p>Postavljamo sigurnosne mjere i pratimo vaše sustave kontinuirano, ne samo jednom godišnje.</p>
        <a class="go" href="usluge.php#nadzor">Detalji →</a>
      </div>
        </div>
      </div>
    </section>

    <section>
      <div class="wrap">
        <span class="file-tag">Popis 02</span>
        <div class="section-head">
          <h2>Zašto tvrtke biraju STRAŽU</h2>
          <p>Ne prodajemo strah — dajemo jasnu sliku rizika i konkretan plan za njihovo smanjenje.</p>
        </div>
        <div class="notes-grid">
          <div class="note-item">
            <span class="tick">✓ Bilješka 01</span>
            <h3>Direktan pristup timu</h3>
            <p>Komunicirate izravno s inženjerima koji rade na vašem projektu, ne s call centrom.</p>
          </div>
          <div class="note-item">
            <span class="tick">✓ Bilješka 02</span>
            <h3>Izvještaji koje razumije i uprava</h3>
            <p>Tehnički detalji za IT tim, jasan sažetak rizika i preporuka za upravu — u istom dokumentu.</p>
          </div>
          <div class="note-item">
            <span class="tick">✓ Bilješka 03</span>
            <h3>Certificirani stručnjaci</h3>
            <p>Tim nosi certifikate OSCP, CISSP, CEH i ISO 27001 Lead Auditor.</p>
          </div>
          <div class="note-item">
            <span class="tick">✓ Bilješka 04</span>
            <h3>Povjerljivost u svakom koraku</h3>
            <p>Svi nalazi tretiraju se strogo povjerljivo, uz potpisan NDA prije početka svakog projekta.</p>
          </div>
        </div>
      </div>
    </section>

    <section>
      <div class="wrap">
        <span class="file-tag">Osoblje</span>
        <div class="section-head">
          <h2>Tim koji stoji iza STRAŽE</h2>
          <p>Iskusni stručnjaci s certifikatima priznatima u industriji, s jasnim ciljem: da razumijete vlastite rizike.</p>
        </div>
        <div class="team-grid team-grid--founders">
      <article class="person-card">
        <div class="avatar" data-badge="AC-001"><span>MV</span></div>
        <div class="person-body">
          <h3>Marko Vidović</h3>
          <span class="person-role">Izvršni direktor i osnivač</span>
          <p>Marko ima više od 15 godina iskustva u kibernetičkoj sigurnosti, od kojih je sedam proveo vodeći sigurnosno-operativni centar (SOC) u bankarskom sektoru. Nositelj je certifikata CISSP i OSCP, a STRAŽU je osnovao s ciljem da malim i srednjim tvrtkama pruži razinu sigurnosti dostupnu inače samo velikim korporacijama.</p>
        </div>
      </article>
      <article class="person-card">
        <div class="avatar" data-badge="AC-002"><span>AK</span></div>
        <div class="person-body">
          <h3>Ana Kovačić</h3>
          <span class="person-role">Operativna direktorica i suosnivačica</span>
          <p>Ana je stručnjakinja za regulatornu usklađenost i upravljanje rizicima s 12 godina iskustva u savjetovanju. Kao ovlaštena ISO 27001 Lead Auditorica, vodi klijente kroz proces certifikacije i usklađivanja s GDPR-om te NIS2 direktivom, s naglaskom na praktična, provediva rješenja.</p>
        </div>
      </article>
        </div>
        <p style="margin-top:1.75rem;"><a class="btn btn-outline btn-sm" href="o-nama.php">Upoznajte cijeli tim</a></p>
      </div>
    </section>

    <section>
      <div class="wrap">
        <span class="file-tag">Arhiva</span>
        <div class="section-head">
          <h2>Najnovije iz naših Novosti</h2>
          <p>Stručni, razumljivi tekstovi o prijetnjama, trendovima i praktičnim koracima za bolju sigurnost.</p>
        </div>
        <div class="articles-grid">
      <article class="article-card">
        <div class="article-thumb"><svg viewBox="0 0 400 250" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Oznaka dosjea uz članak">
    <rect width="400" height="250" fill="var(--paper-2)"/>
    <rect x="0" y="0" width="400" height="250" fill="none" stroke="var(--line)" stroke-width="1"/>
    <rect x="24" y="24" width="118" height="16" fill="none" stroke="var(--ink)" stroke-width="1.4"/>
    <text x="30" y="36" font-family="'IBM Plex Mono',monospace" font-size="10" letter-spacing="1" fill="var(--ink)">DS-104</text>
    <g fill="var(--ink)" opacity="0.85">
      <rect x="24" y="70" width="230" height="6"/>
      <rect x="24" y="88" width="170" height="6"/>
      <rect x="24" y="106" width="200" height="6"/>
      <rect x="24" y="124" width="120" height="6"/>
    </g>
    <rect x="24" y="150" width="352" height="1" fill="var(--line)"/>
    <circle cx="365" cy="200" r="26" fill="none" stroke="var(--accent)" stroke-width="1.6" transform="rotate(-10 365 200)"/>
    <text x="365" y="204" text-anchor="middle" font-family="'Roboto Slab',serif" font-size="9" font-weight="700" fill="var(--accent)" transform="rotate(-10 365 200)">STRAŽA</text>
  </svg></div>
        <div class="article-body">
          <p class="article-meta">Osnove sigurnosti · 28.08.2026. · 6 min čitanja</p>
          <h3><a href="clanci/5-najcescih-sigurnosnih-propusta.php">5 najčešćih sigurnosnih propusta u malim i srednjim tvrtkama</a></h3>
          <p>Većina uspješnih napada ne koristi sofisticirane tehnike — oslanja se na propuste koji se mogu izbjeći. Pregledali smo pet najčešćih.</p>
          <a class="read-more" href="clanci/5-najcescih-sigurnosnih-propusta.php">Pročitaj više →</a>
        </div>
      </article>
      <article class="article-card">
        <div class="article-thumb"><svg viewBox="0 0 400 250" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Oznaka dosjea uz članak">
    <rect width="400" height="250" fill="var(--paper-2)"/>
    <rect x="0" y="0" width="400" height="250" fill="none" stroke="var(--line)" stroke-width="1"/>
    <rect x="24" y="24" width="118" height="16" fill="none" stroke="var(--ink)" stroke-width="1.4"/>
    <text x="30" y="36" font-family="'IBM Plex Mono',monospace" font-size="10" letter-spacing="1" fill="var(--ink)">DS-109</text>
    <g fill="var(--ink)" opacity="0.85">
      <rect x="24" y="70" width="230" height="6"/>
      <rect x="24" y="88" width="170" height="6"/>
      <rect x="24" y="106" width="200" height="6"/>
      <rect x="24" y="124" width="120" height="6"/>
    </g>
    <rect x="24" y="150" width="352" height="1" fill="var(--line)"/>
    <circle cx="365" cy="200" r="26" fill="none" stroke="var(--accent)" stroke-width="1.6" transform="rotate(-10 365 200)"/>
    <text x="365" y="204" text-anchor="middle" font-family="'Roboto Slab',serif" font-size="9" font-weight="700" fill="var(--accent)" transform="rotate(-10 365 200)">STRAŽA</text>
  </svg></div>
        <div class="article-body">
          <p class="article-meta">Prijetnje · 15.08.2026. · 5 min čitanja</p>
          <h3><a href="clanci/phishing-napadi-2026.php">Phishing napadi u 2026.: kako prepoznati i zaustaviti prevaru</a></h3>
          <p>Phishing poruke postaju sve uvjerljivije, a razlikuju li se uopće od legitimne komunikacije? Donosimo praktične znakove upozorenja.</p>
          <a class="read-more" href="clanci/phishing-napadi-2026.php">Pročitaj više →</a>
        </div>
      </article>
      <article class="article-card">
        <div class="article-thumb"><svg viewBox="0 0 400 250" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Oznaka dosjea uz članak">
    <rect width="400" height="250" fill="var(--paper-2)"/>
    <rect x="0" y="0" width="400" height="250" fill="none" stroke="var(--line)" stroke-width="1"/>
    <rect x="24" y="24" width="118" height="16" fill="none" stroke="var(--ink)" stroke-width="1.4"/>
    <text x="30" y="36" font-family="'IBM Plex Mono',monospace" font-size="10" letter-spacing="1" fill="var(--ink)">DS-112</text>
    <g fill="var(--ink)" opacity="0.85">
      <rect x="24" y="70" width="230" height="6"/>
      <rect x="24" y="88" width="170" height="6"/>
      <rect x="24" y="106" width="200" height="6"/>
      <rect x="24" y="124" width="120" height="6"/>
    </g>
    <rect x="24" y="150" width="352" height="1" fill="var(--line)"/>
    <circle cx="365" cy="200" r="26" fill="none" stroke="var(--accent)" stroke-width="1.6" transform="rotate(-10 365 200)"/>
    <text x="365" y="204" text-anchor="middle" font-family="'Roboto Slab',serif" font-size="9" font-weight="700" fill="var(--accent)" transform="rotate(-10 365 200)">STRAŽA</text>
  </svg></div>
        <div class="article-body">
          <p class="article-meta">Usklađenost · 02.08.2026. · 7 min čitanja</p>
          <h3><a href="clanci/zasto-je-iso-27001-standard.php">Zašto je ISO 27001 postao standard, a ne izbor</a></h3>
          <p>Sve više poslovnih partnera i investitora traži dokaz o upravljanju informacijskom sigurnošću. Objašnjavamo zašto i kako krenuti.</p>
          <a class="read-more" href="clanci/zasto-je-iso-27001-standard.php">Pročitaj više →</a>
        </div>
      </article>
        </div>
        <p style="margin-top:1.75rem;"><a class="btn btn-outline btn-sm" href="novosti.php">Svi članci</a></p>
      </div>
    </section>

    <section class="cta-band">
      <div class="wrap">
        <h2>Provjerite jeste li izloženi riziku — prije nego što to netko drugi otkrije.</h2>
        <p>Prvi razgovor je besplatan i bez obaveza. Recite nam s čime se suočavate, a mi ćemo predložiti sljedeći korak.</p>
        <div class="hero-ctas">
          <a class="btn btn-primary" href="kontakt.php">Kontaktirajte nas</a>
        </div>
      </div>
    </section>

  </main>

  <?php
 include "podnozje.php";
 ?>

  <script src="js/script.js"></script>

  <?php
require_once "dijelovi/funkcije.php";
?>

<?php foreach ($m as $stavka): ?>
    <div class="stavka">
        <span><?php echo zvjezdice($stavka["ocjena"]); ?></span>
    </div>
<?php endforeach; ?>

</body>
</html>
