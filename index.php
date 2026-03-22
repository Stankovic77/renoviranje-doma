<?php
session_start();
require_once "php/db.php";

// Provera da li je korisnik ulogovan
$logged_in = false;
$user = null;
if(isset($_SESSION['user_id'])){
    $logged_in = true;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
<meta charset="UTF-8">
    <meta name="description" content="Kalkulator za renoviranje doma. Izračunajte cenu renoviranja sobe, kupatila ili krova.">
    <meta property="og:title" content="Kalkulator renoviranja">
    <meta property="og:description" content="Besplatan kalkulator za procenu troškova renoviranja">

    <script type="application/ld+json">
    {
        "@context":"https://schema.org",
        "@type":"WebSite",
        "name":"RenoviranjeDoma",
        "url":"https://renoviranjedoma.rs"
    }
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>RenoviranjeDoma.rs – Kalkulator i procena troškova renoviranja</title>
    <link rel="icon" href="/img/logo-favicon.png" type="image/png">
    <link rel="icon" type="image/png" sizes="180x180" href="/images/apple-icon-180x180.png">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/notifications.css">
</head>
<body>

<header class="header">
    <div class="container header-inner">

        <!-- LOGO -->
        <a href="index.php" class="logo">
            <img src="/images/logo.png" alt="RenoviranjeDoma.rs">
        </a>

        <!-- NAV -->
        <nav class="nav" id="mainNav">
            <a href="o-nama.html">O nama</a>
            <a href="kako-funkcionise.html">Kako funkcioniše</a>
            <a href="kontakt.html">Kontakt</a>
        </nav>
        
        <nav class="nav" id="reglogNav">
            <?php if(!$logged_in): ?>
                <a href="#" id="loginLink">Prijava</a>
                <a href="#" id="registerLink">Registracija</a>
            <?php else: ?>
                <div class="user-avatar" id="userAvatar">
                    <span style="color: white; font-size: 18px; font-weight: bold;">👤</span>
                </div>
                <div class="user-dropdown" id="userDropdown" style="display:none;">
                    <div class="user-profile-header">
                        <div class="user-avatar" style="width: 50px; height: 50px; background: var(--accent);">
                            <span style="color: white; font-size: 22px;">👤</span>
                        </div>
                        <div class="user-profile-info">
                            <div class="user-profile-name"><?= htmlspecialchars($user['name']) ?></div>
                            <div class="user-profile-email">@<?= htmlspecialchars($user['username']) ?></div>
                        </div>
                    </div>
                    
                    <p><strong>Status:</strong> <?= strtoupper($user['status']) ?></p>
                    <p><strong>Kalkulacije preostale:</strong> <?= $user['calculations_left'] ?></p>
                    
                    <a href="calculations.php" style="color: #000;">📊 Istorija kalkulacija</a>
                    <a href="php/logout.php" style="color: #000;">🚪 Logout</a>
                </div>
            <?php endif; ?>
        </nav>

        <!-- BURGER -->
        <button class="burger" id="burgerBtn" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
        
        <!-- MOBILE MENU -->
        <div class="mobile-menu" id="mobileMenu">
            <?php if(!$logged_in): ?>
                <a href="#" id="loginLinkMobile">Prijava</a>
                <a href="#" id="registerLinkMobile">Registracija</a>
            <?php else: ?>
                <div class="mobile-user-profile">
                    <div class="mobile-user-avatar">
                        <span style="color: white; font-size: 18px; font-weight: bold;">👤</span>
                    </div>
                    <div class="mobile-user-info">
                        <strong><?= htmlspecialchars($user['name']) ?></strong>
                        <span>@<?= htmlspecialchars($user['username']) ?></span>
                    </div>
                </div>
                <a href="calculations.php">📊 Istorija kalkulacija</a>
                <a href="php/logout.php">🚪 Logout</a>
            <?php endif; ?>
        </div>

    </div>
</header>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <h1>Planirate renoviranje doma? </h1>
            <p>Izaberite jedan od dva kalkulatora, prvi kalkulator je besplatan za koriscenje dok pro kalkulator mozete koristiti po pristupacnoj ceni.</p>
            <button id="openFreeCalculator" class="primary-btn">🧮 Pokreni kalkulator</button><br>
            <!-- Button u slucaju da treba <button id="openProCalculator" class="secondary-btn">💎 Pokreni PRO kalkulator</button>-->
        </div>
        
       
       
    <!-- DESNI DEO: tabela -->
    
             <!-- DESNO: MINI PRICING -->
    <div class="hero-right pricing-mini">

      <div class="card">
        <h3>PRO</h3>
        
        <ul>
           
          <li>✔ Sve iz besplatnog</li>
          <li>✔ 5 izveštaja</li>
          <li>✔ PDF izveštaj</li>
          <li>✔ Detaljna razrada</li>
          <li>✔ Cene po gradovima</li>
          <li>✔ Procena trajanja radova</li>
          <li>✔ Azurirana cena materijala svake nedelje</li>
          <li>✔ Blizi raspon cena</li>
          
        </ul>
        <hr>
        <p class="price">5€ </p>
        <button id="openProCalculator" class="secondary-btn">💎Premium</button>
      </div>

      <div class="card pro">
        <div class="badge">PRO - Premium</div>
        <h3>PRO</h3>
        
        <ul>
           
          <li>✔ Sve iz besplatnog</li>
          <li>✔ 15 izveštaja</li>
          <li>✔ PDF izveštaj</li>
          <li>✔ Detaljna razrada</li>
          <li>✔ Cene po gradovima</li>
          <li>✔ Procena trajanja radova</li>
          <li>✔ Azurirana cena materijala svake nedelje</li>
          <li>✔ Blizi raspon cena</li>
          
        </ul>
        <hr>
        <p class="price">10€ </p>
        <button id="openProCalculator" class="secondary-btn">💎Premium</button>
        

       
      </div>

    </div>

  </div>
  
</section>



<!-- MODAL -->
<div id="calculatorModal" class="modal">
    <div class="modal-box">
        <span class="close" id="modalClose">&times;</span>

        <h2>Šta renovirate?</h2>
        <p class="modal-subtitle">Korak po korak do tačne procene</p>

        <!-- PROGRESS -->
        <div class="progress-wrapper">
            <div class="progress-text" id="progressText">Korak 0 od 8</div>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>

        <div class="option-grid">
            <button class="type-btn" data-type="krov">🏠 Krov</button>
            <button class="type-btn" data-type="soba">🛋️ Soba</button>
            <button class="type-btn" data-type="kupatilo">🚿 Kupatilo</button>
        </div>

        <div id="calculatorContent"></div>
    </div>
</div>

<!-- AUTH MODAL -->

<div id="authModal" class="modal">

<div class="modal-box auth-box">

<span class="close" id="authClose">&times;</span>

<div class="auth-tabs">

<button id="tabLogin" class="active">Prijava</button>
<button id="tabRegister">Registracija</button>

</div>

<!-- LOGIN -->

<div id="loginForm" class="auth-form active">

<input type="email" id="loginEmail" placeholder="Email">
<input type="password" id="loginPass" placeholder="Lozinka">

<button id="loginSubmit" class="primary-btn">Prijava</button>

</div>

<!-- REGISTER -->

<div id="registerForm" class="auth-form">
<input type="text" id="regName" placeholder="Ime" required>
<input type="text" id="regUsername" placeholder="Korisničko ime" required>
<input type="email" id="regEmail" placeholder="Email" required>
<input type="password" id="regPass" placeholder="Lozinka" required>
<button id="registerSubmit" class="primary-btn"><center>Registracija</center></button>
</div>

<div class="google-divider">ili</div>


</div>
</div>


<footer class="footer">

  <div class="footer-container">

    <!-- LOGO + OPIS -->
    <div class="footer-brand">
      <img src="images/logo.png" alt="logo" class="footer-logo">
      <p>Pametno planirajte renoviranje uz precizne procene i alate.</p>
    </div>

    <!-- LINKOVI -->
    <div class="footer-links">
      <h4>Proizvod</h4>
      <a href="#">Kalkulator</a>
      <a href="#">Cene</a>
      <a href="#">PRO verzija</a>
    </div>

    <div class="footer-links">
      <h4>Kompanija</h4>
      <a href="#">O nama</a>
      <a href="#">Kontakt</a>
      <a href="#">Blog</a>
    </div>

    <!-- SUBSCRIBE -->
    <div class="footer-subscribe">
      <h4>Prijavi se</h4>
      <p>Dobij najnovije cene i savete</p>

      <form id="subscribeForm" class="subscribe-box">
        <input type="email" placeholder="Tvoj email" required>
        <button type="submit">→</button>
      </form>
    </div>

  </div>

  <div class="footer-bottom">
    © 2026 RenoviranjeDoma — Sva prava zadržana.
    <div class="live-stats">
      <span class="live-indicator">🔴 LIVE</span>
      <span class="stats-text">
        <span id="userCount">2</span> registrovana korisnika
      </span>
    </div>
  </div>

</footer>
<script>
<?php if($logged_in): ?>
    const avatar = document.getElementById('userAvatar');
    const dropdown = document.getElementById('userDropdown');
    avatar.addEventListener('click', () => {
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    });
<?php endif; ?>

// Mobile menu toggle
const burgerBtn = document.getElementById('burgerBtn');
const mobileMenu = document.getElementById('mobileMenu');

burgerBtn.addEventListener('click', () => {
    mobileMenu.style.display = mobileMenu.style.display === 'block' ? 'none' : 'block';
});

// Mobile login/register links
<?php if(!$logged_in): ?>
const loginLinkMobile = document.getElementById('loginLinkMobile');
const registerLinkMobile = document.getElementById('registerLinkMobile');

loginLinkMobile.addEventListener('click', () => {
    mobileMenu.style.display = 'none';
    document.getElementById('loginLink').click();
});

registerLinkMobile.addEventListener('click', () => {
    mobileMenu.style.display = 'none';
    document.getElementById('registerLink').click();
});
<?php endif; ?>

// Live user counter update
function updateUserCount() {
    fetch('php/get_user_count.php')
        .then(response => response.json())
        .then(data => {
            const userCountElement = document.getElementById('userCount');
            if (userCountElement && data.count !== undefined) {
                userCountElement.textContent = data.count;
            }
        })
        .catch(error => console.error('Error fetching user count:', error));
}

// Update user count every 10 seconds
setInterval(updateUserCount, 10000);
updateUserCount(); // Initial call

<?php if(isset($_GET['verified'])): ?>
    showNotification('Nalog je uspešno verifikovan! Možete se prijaviti.', 'success');
<?php elseif(isset($_GET['error'])): ?>
    <?php if($_GET['error'] === 'invalid_code'): ?>
        showNotification('Nevažeći verifikacioni kod!', 'error');
    <?php else: ?>
        showNotification('Greška pri verifikaciji!', 'error');
    <?php endif; ?>
<?php endif; ?>
</script>

<script src="/js/app.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

</body>
</html>
