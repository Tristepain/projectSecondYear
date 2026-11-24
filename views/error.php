<?php

declare(strict_types=1);

$currentCode = http_response_code();
$statusCode = (is_int($currentCode) && $currentCode >= 400) ? $currentCode : 500;
$errors = (isset($errors) && is_array($errors) && $errors !== []) ? $errors : ['Internal Server Error'];
$homeUrl ??= ($basePath ?? '') . '/';
$e = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Erreur <?= $e($statusCode) ?> — Compagnon Billard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= $e($basePath ?? '') ?>/css/app.css">
</head>

<body class="bg-paper text-ink">

  <!-- ERROR -->
  <main class="flex min-h-screen flex-col items-center justify-center px-6 py-14 text-center">
    <a href="<?= $e($homeUrl) ?>" class="mb-14 flex items-center gap-2">
      <svg width="26" height="26" viewBox="0 0 30 30" aria-hidden="true">
        <circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/>
        <circle cx="15" cy="15" r="4" fill="#C69B3D"/>
      </svg>
      <span class="font-display text-xl text-felt">Compagnon Billard</span>
    </a>
    <p class="font-display text-8xl font-semibold leading-none text-felt sm:text-9xl"><?= $e($statusCode) ?></p>
    <h1 class="mt-6 page-title">
      <?php foreach ($errors as $error): ?>
        <span class="block"><?= $e($error) ?></span>
      <?php endforeach; ?>
    </h1>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <button id="back-button" type="button" class="btn-secondary">Page précédente</button>
      <a href="<?= $e($homeUrl) ?>" class="btn-primary">Retour à l'accueil</a>
    </div>
  </main>

  <!-- ERROR PAGE SCRIPT -->
  <script>
    /**
    * Goes back to the previous page when it belongs to this site, otherwise to the home page.
    * A direct visit or an arrival from another site has no in-site page to go back to.
    *
    * @returns {void}
    */
    function goBack() {
      const homeUrl = <?= json_encode($homeUrl, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;
      const referrer = document.referrer;

      if (referrer !== '' && new URL(referrer).origin === window.location.origin) {
        window.history.back();
      } else {
        window.location.href = homeUrl;
      }
    }

    document.getElementById('back-button').addEventListener('click', goBack);
  </script>

</body>

</html>
