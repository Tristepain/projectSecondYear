<?php
$errors = $errors ?? [];
$homeUrl = ($GLOBALS['basePath'] ?? '') . '/';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Erreur <?= http_response_code() ?> — Compagnon Billard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= htmlspecialchars(($GLOBALS['basePath'] ?? '') . '/css/app.css') ?>">
</head>

<body class="bg-paper text-ink">

  <!-- ERROR -->
  <main class="flex min-h-screen flex-col items-center justify-center px-6 py-14 text-center">
    <a href="<?= htmlspecialchars($homeUrl) ?>" class="mb-14 flex items-center gap-2">
      <svg width="26" height="26" viewBox="0 0 30 30" aria-hidden="true">
        <circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/>
        <circle cx="15" cy="15" r="4" fill="#C69B3D"/>
      </svg>
      <span class="font-display text-xl text-felt">Compagnon Billard</span>
    </a>
    <p class="font-display text-8xl font-semibold leading-none text-felt sm:text-9xl"><?= http_response_code() ?></p>
    <h1 class="mt-6 page-title"><?php foreach( $errors as $message ){ echo '<span class="block">' . htmlspecialchars($message) . '</span>'; } ?></h1>


    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <button id="back-button" type="button" class="btn-secondary">Page précédente</button>
      <a href="<?= htmlspecialchars($homeUrl) ?>" class="btn-primary">Retour à l'accueil</a>
    </div>
  </main>

  <!-- ERROR PAGE SCRIPT -->
  <script>
    /**
     * Goes back to the previous page, or to the home page when there is no history.
     *
     * @returns {void}
     * A direct visit (link opened in a new tab, typed URL) has no history to go back to.
     */
    function goBack() {
      if (window.history.length > 1) {
        window.history.back();
      } else {
        window.location.href = <?= json_encode($homeUrl) ?>;
      }
    }

    document.getElementById('back-button').addEventListener('click', goBack);
  </script>

</body>

</html>
