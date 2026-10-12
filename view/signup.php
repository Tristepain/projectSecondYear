<!DOCTYPE html>
<html lang="fr">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription — Compagnon Billard</title>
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

  <!-- HEADER -->
  <header class="border-b border-line bg-white">
    <div class="mx-auto flex max-w-3xl flex-wrap items-center gap-3 px-6 py-5">
      <svg width="28" height="28" viewBox="0 0 30 30" aria-hidden="true">
        <circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/>
        <circle cx="15" cy="15" r="4" fill="#C69B3D"/>
      </svg>
      <span class="font-display text-xl text-felt">Compagnon Billard</span>
      <span class="ml-auto text-sm text-ink/40">
        Déjà adhérent ?
        <a href="login.html" class="text-felt hover:underline">Se connecter</a>
      </span>
    </div>
  </header>

  <!-- SIGNUP FORM -->
  <main class="mx-auto max-w-3xl px-6 py-12">
    <h1 class="font-display text-3xl">Demande d'adhésion</h1>
    <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink/50">Renseignez vos informations ci-dessous. Votre demande sera examinée par le bureau après vérification du paiement de la cotisation.</p>

    <form class="mt-10 space-y-12">
      <!-- ACCOUNT -->
      <section>
        <h2 class="mb-4 font-display text-lg text-felt-dark">1 — Compte</h2>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="email" class="form-label">Adresse e-mail</label>
            <input id="email" type="email" placeholder="prenom.nom@exemple.fr" required class="form-input">
          </div>
          <div>
            <label for="password" class="form-label">Mot de passe</label>
            <input id="password" type="password" placeholder="••••••••" required class="form-input">
          </div>
        </div>
      </section>

      <!-- PERSONAL INFORMATION -->
      <section>
        <h2 class="mb-4 font-display text-lg text-felt-dark">2 — Informations personnelles</h2>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="last-name" class="form-label">Nom</label>
            <input id="last-name" type="text" required class="form-input">
          </div>
          <div>
            <label for="first-name" class="form-label">Prénom</label>
            <input id="first-name" type="text" required class="form-input">
          </div>
          <div>
            <label for="birth-date" class="form-label">Date de naissance</label>
            <input id="birth-date" type="text" inputmode="numeric" placeholder="jj/mm/aaaa" pattern="\d{2}/\d{2}/\d{4}" title="Format jj/mm/aaaa" class="form-input">
          </div>
          <div>
            <label for="phone-number" class="form-label">Téléphone</label>
            <input id="phone-number" type="tel" placeholder="06 12 34 56 78" class="form-input">
          </div>
          <div class="sm:col-span-2">
            <label for="club" class="form-label">Club de rattachement</label>
            <select id="club" class="form-input">
              <option>Billard Club 63</option>
              <option>Club Billard Auvergnat</option>
            </select>
          </div>
        </div>
      </section>

      <!-- DOCUMENTS -->
      <section>
        <h2 class="mb-4 font-display text-lg text-felt-dark">3 — Documents administratifs</h2>
        <div class="flex items-center justify-between gap-3 rounded-lg border border-dashed border-line bg-white px-4 py-3.5">
          <div>
            <p class="text-sm font-medium">Formulaire d'adhésion signé</p>
            <p class="text-xs text-ink/40">PDF, JPG — 5 Mo max</p>
          </div>
          <button type="button" class="btn-edit">Ajouter</button>
        </div>
      </section>

      <!-- MEMBERSHIP FEE -->
      <section>
        <h2 class="mb-4 font-display text-lg text-felt-dark">4 — Cotisation</h2>
        <div class="overflow-hidden card">
          <div class="flex items-center justify-between px-5 py-4 text-sm">
            <span class="text-ink/60">Fédération française de billard</span>
            <span class="text-ink/80">42,00 €</span>
          </div>
          <div class="flex items-center justify-between border-t border-line px-5 py-4 text-sm">
            <span class="text-ink/60">Ligue LBABA</span>
            <span class="text-ink/80">18,00 €</span>
          </div>
          <div class="flex items-center justify-between border-t border-line px-5 py-4 text-sm">
            <span class="text-ink/60">Cotisation du club</span>
            <span class="text-ink/80">30,00 €</span>
          </div>
          <div class="flex items-center justify-between border-t border-line bg-felt/5 px-5 py-4">
            <span class="font-medium">Total à régler</span>
            <span class="font-display text-lg text-felt-dark">90,00 €</span>
          </div>
        </div>
        <p class="mt-3 text-xs leading-relaxed text-ink/45">Ce montant est réglé physiquement auprès du trésorier du club.</p>
      </section>

      <div class="flex flex-wrap items-center justify-between gap-4 border-t border-line pt-4">
        <p class="max-w-xs text-xs text-ink/40">Après envoi, votre demande passe en statut « en attente » jusqu'à validation par un administrateur.</p>
        <button type="submit" class="btn-primary">Envoyer ma demande</button>
      </div>
    </form>
  </main>

</body>

</html>
