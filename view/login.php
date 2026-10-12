<!DOCTYPE html>
<html lang="fr">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Compagnon Billard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            felt: { DEFAULT: '#1F4D3D', light: '#2C6650', dark: '#153A2D' },
            brass: { DEFAULT: '#C69B3D', light: '#E2C784' },
            wood: '#7A4B28',
            ink: '#1C1F1D',
            paper: '#FAF9F5',
            line: '#E4E1D8',
            available: '#2F8F5B',
            occupied: '#C0392B',
            pending: '#C69B3D',
            outoforder: '#8C8C88'
          },
          fontFamily: {
            display: ['Fraunces', 'serif'],
            sans: ['Inter', 'sans-serif']
          }
        }
      }
    };
  </script>

  <style type="text/tailwindcss">
    @layer components {
      .nav-group-title {
        @apply mb-2 px-3 text-xs font-semibold uppercase tracking-wide text-paper/40;
      }

      .nav-link {
        @apply flex items-center rounded-md px-3 py-2 text-paper/70 transition-colors hover:bg-white/5 hover:text-white;
      }

      .nav-link-active {
        @apply flex items-center rounded-md bg-white/10 px-3 py-2 font-medium text-white;
      }

      .page-header {
        @apply flex flex-wrap items-center justify-between gap-3 border-b border-line bg-white px-4 py-5 sm:px-8;
      }

      .page-title {
        @apply font-display text-2xl;
      }

      .page-subtitle {
        @apply mt-0.5 text-sm text-ink/45;
      }

      .card {
        @apply rounded-xl border border-line bg-white;
      }

      .card-title {
        @apply font-display text-lg;
      }

      .section-label {
        @apply mb-3 text-xs font-semibold uppercase tracking-wide text-ink/40;
      }

      .form-label {
        @apply mb-1.5 block text-sm font-medium text-ink/80;
      }

      .form-input {
        @apply w-full rounded-lg border border-line bg-white px-3.5 py-2.5 text-sm placeholder:text-ink/30 focus:border-felt focus:outline-none focus:ring-2 focus:ring-felt/30;
      }

      .form-input-compact {
        @apply rounded-lg border border-line bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-felt/30;
      }

      .form-choice {
        @apply flex items-center gap-2 rounded-lg border border-line px-3 py-2 text-sm;
      }

      .filter-tab {
        @apply rounded-full border border-line bg-white px-3 py-1.5 text-xs font-medium text-ink/60 hover:bg-paper;
      }

      .filter-tab-active {
        @apply rounded-full border border-felt bg-felt px-3 py-1.5 text-xs font-medium text-white;
      }

      .switch {
        @apply relative h-6 w-11 shrink-0 rounded-full bg-line transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform peer-checked:bg-felt peer-checked:after:translate-x-5 peer-focus-visible:ring-2 peer-focus-visible:ring-felt/30;
      }

      .btn-primary {
        @apply rounded-lg bg-felt px-5 py-2.5 text-sm font-medium text-paper transition-colors hover:bg-felt-dark disabled:cursor-not-allowed disabled:opacity-40;
      }

      .btn-secondary {
        @apply rounded-lg border border-line bg-white px-5 py-2.5 text-sm font-medium transition-colors hover:bg-paper;
      }

      .btn-danger {
        @apply rounded-lg bg-occupied px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-occupied/90 disabled:cursor-not-allowed disabled:opacity-40;
      }

      .btn-edit {
        @apply rounded-md border border-felt/30 px-3 py-1.5 text-xs font-medium text-felt hover:bg-felt/5;
      }

      .btn-delete {
        @apply rounded-md border border-occupied/30 px-3 py-1.5 text-xs font-medium text-occupied hover:bg-occupied/5;
      }

      .badge {
        @apply whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium;
      }

      .table-head {
        @apply whitespace-nowrap bg-paper text-left text-xs uppercase tracking-wide text-ink/40;
      }

      .table-header-cell {
        @apply px-6 py-3 font-medium;
      }

      .table-cell {
        @apply px-6 py-3.5;
      }
    }
  </style>

</head>

<body class="bg-paper text-ink">

  <div class="grid min-h-screen lg:grid-cols-2">

    <!-- BRAND PANEL -->
    <div class="relative hidden flex-col justify-between overflow-hidden bg-felt px-16 py-14 text-paper lg:flex">
      <svg class="absolute -bottom-24 -right-24 opacity-[0.08]" width="520" height="520" viewBox="0 0 520 520" aria-hidden="true">
        <circle cx="260" cy="260" r="240" fill="none" stroke="#C69B3D" stroke-width="2"/>
        <circle cx="260" cy="260" r="170" fill="none" stroke="#C69B3D" stroke-width="2"/>
        <circle cx="260" cy="260" r="100" fill="none" stroke="#C69B3D" stroke-width="2"/>
      </svg>

      <div class="relative flex items-center gap-3">
        <svg width="34" height="34" viewBox="0 0 30 30" aria-hidden="true">
          <circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/>
          <circle cx="15" cy="15" r="4" fill="#C69B3D"/>
        </svg>
        <span class="font-display text-2xl">Compagnon Billard</span>
      </div>

      <div class="relative max-w-sm">
        <p class="font-display text-3xl leading-snug">Vos salles, vos tables, votre saison — au même endroit.</p>
        <p class="mt-4 text-sm leading-relaxed text-paper/60">Réservez une table, suivez le calendrier du club et retrouvez les informations de votre adhésion en un coup d'œil.</p>
      </div>

      <p class="relative text-xs text-paper/40">Ligue LBABA · Fédération française de billard</p>
    </div>

    <!-- LOGIN FORM -->
    <div class="flex items-center justify-center px-6 py-14">
      <div class="w-full max-w-sm">
        <div class="mb-10 flex items-center gap-2 lg:hidden">
          <svg width="26" height="26" viewBox="0 0 30 30" aria-hidden="true">
            <circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/>
            <circle cx="15" cy="15" r="4" fill="#C69B3D"/>
          </svg>
          <span class="font-display text-xl text-felt">Compagnon Billard</span>
        </div>

        <h1 class="page-title">Connexion</h1>
        <p class="mt-1 text-sm text-ink/50">Accédez à votre espace adhérent.</p>

        <form class="mt-8 space-y-5">
          <div>
            <label for="email" class="form-label">Adresse e-mail</label>
            <input id="email" type="email" placeholder="prenom.nom@exemple.fr" required class="form-input">
          </div>
          <div>
            <div class="mb-1.5 flex items-center justify-between">
              <label for="password" class="block text-sm font-medium text-ink/80">Mot de passe</label>
              <a href="#" class="text-xs text-felt hover:underline">Mot de passe oublié ?</a>
            </div>
            <input id="password" type="password" placeholder="••••••••" required class="form-input">
          </div>
          <button type="submit" class="w-full btn-primary">Se connecter</button>
        </form>

        <p class="mt-8 text-center text-sm text-ink/60">
          Pas encore adhérent ?
          <a href="signup.html" class="font-medium text-felt hover:underline">Créer un compte</a>
        </p>
      </div>
    </div>
  </div>

</body>

</html>
