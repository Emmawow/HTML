<?php
// Läs datan. Nyckeln i $_POST är fältets name-attribut.
$name   = $_POST["name"] ?? '';
$email  = $_POST["email"] ?? '';
$message = $_POST["message"] ?? '';
function printError($field, $error) {
    $safeId = htmlspecialchars($field, ENT_QUOTES, 'UTF-8');
    $safeError = htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
    echo "<p id='{$safeId}-error' class='contact-confirmation__error' role='alert'>{$safeError}</p>";
}
?>
<!DOCTYPE html>
<html lang="sv">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Bekräftelsemeddelande för kontaktformulär. Grupp 27 HTML-uppgift: Barbie Portfolio." />
    <title>Kontaktbekräftelse - Grupp 27 Projektuppgift</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="icon" href="images/favicon.ico" type="image/x-icon" />
    <script src="js/script.js" defer></script>
  </head>
  <body>
    <a class="skip-link" href="#main">Hoppa till innehåll!</a>
    <img class="barbie-logo__image" src="images/Logo_barbie.png" alt="Barbies Logga" />
    <header class="site-header">
      <!--Huvudmeny-->
      <nav class="main-nav" aria-label="Huvudmeny">
        <ul class="main-nav__list">
          <li class="main-nav__item">
            <a class="main-nav__link" href="index-grupp27.html">Hem</a>
          </li>
          <li class="main-nav__item">
            <a class="main-nav__link" href="subpages/about-grupp27.html">Om mig</a>
          </li>
          <li class="main-nav__item">
            <a class="main-nav__link" href="subpages/competencies-grupp27.html">Kompetenser</a>
          </li>
          <li class="main-nav__item">
            <a class="main-nav__link" href="subpages/projects-grupp27.html">Projekt</a>
          </li>
          <li class="main-nav__item">
            <a class="main-nav__link" href="subpages/education-grupp27.html">Utbildning</a>
          </li>
          <li class="main-nav__item">
            <a class="main-nav__link" href="subpages/contact-grupp27.html">Kontakt</a>
          </li>
          <li class="main-nav__item">
            <a class="main-nav__link" href="subpages/resume-grupp27.html">CV</a>
          </li>
        </ul>
      </nav>
    </header>
    <main id="main">
        <section class="contact-confirmation" aria-labelledby="form-confirmation-heading">
            <h1 class="page-title" id="form-confirmation-heading">Kontaktbekräftelse</h1>
            <?php if ($name === ''): ?>
                <?php printError('name', 'Du måste fylla i ditt namn!'); ?>
                <p><a href="subpages/contact-grupp27.html">Går tillbaka till kontaktformuläret.</a></p>
            <?php elseif ($email === ''|| !filter_var($email, FILTER_VALIDATE_EMAIL)): ?>
                <?php printError('email', 'Du måste fylla i en giltig e-postadress!'); ?>
                <p><a href="subpages/contact-grupp27.html">Går tillbaka till kontaktformuläret.</a></p>
            <?php elseif ($message === ''): ?>
                <?php printError('message', 'Du måste fylla i ett meddelande!'); ?>
                <p><a href="subpages/contact-grupp27.html">Går tillbaka till kontaktformuläret.</a></p>
            <?php else: ?>
                <p>Tack så jätte mycket för ditt meddelande! Jag återkommer till dig så snart som möjligt med ett svar på ditt meddelande. Tyvärr så får jag väldigt många meddelanden just nu vilket gör att det tar längre tid att svara. Förväntad svarstid: inte inom din livstid. Jag hoppas att du har det så bra så länge, ha en fortsatt trevlig dag! Hälsningar, Barbie.</p>
                <p>Namn: <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
                <p>E-post: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
                <p>Meddelande: <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>

            <?php endif; ?>
            </section>
     </main>
    <footer class="site-footer">
      <p class="site-footer__text">
        &copy; 2026 Barbara Millicent Roberts & Grupp 27
      </p>
    </footer>
  </body>
</html>