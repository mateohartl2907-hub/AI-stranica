<?php
 //TSD-4RT | M.H | 27.10.2026

 
 
 ?>
<?php
$izbornik = [
    "index.php"    => "Početna",
    "usluge.php"   => "Usluge",
    "kontakt.php"  => "Kontakt",
  
];

$trenutnaStranica = $trenutnaStranica ?? "";
?>


<nav>
    <?php foreach ($izbornik as $datoteka => $natpis): ?>
        <?php $klasa = ($datoteka === $trenutnaStranica) ? ' class="aktivna"' : ''; ?>
        <a href="<?= $datoteka ?>"<?= $klasa ?>><?= $natpis ?></a>
    <?php endforeach; ?>
</nav>
<header class="site-header">
    <div class="wrap">
      <a class="brand" href="index.html">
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
          <li><a href="index.php" aria-current="page">Početna</a></li>
          <li><a href="o-nama.php">O nama</a></li>
          <li><a href="usluge.php">Usluge</a></li>
          <li><a href="novosti.php">Novosti</a></li>
          <li><a href="kontakt.php">Kontakt</a></li>
          </ul>
        </div>
      </nav>
      <div class="header-actions">
        <a class="btn btn-ghost btn-sm" href="kontakt.html">Zatražite ponudu</a>
        <button class="nav-toggle" aria-label="Otvori navigaciju" aria-expanded="false">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M2 5H18M2 10H18M2 15H18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        </button>
      </div>
    </div>
  </header>