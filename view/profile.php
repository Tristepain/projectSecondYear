<!DOCTYPE html>
<html lang="fr">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil — Compagnon Billard</title>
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

  <!-- MENU -->
  <div id="menu-overlay" class="pointer-events-none fixed inset-0 z-30 bg-ink/50 opacity-0 transition-opacity duration-200 motion-reduce:transition-none lg:hidden" aria-hidden="true"></div>

  <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-felt text-paper/90 transition-transform duration-200 motion-reduce:transition-none lg:translate-x-0">
    <button id="menu-close" type="button" aria-label="Fermer le menu" class="absolute right-3 top-4 flex h-9 w-9 items-center justify-center rounded-md text-paper/70 hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brass lg:hidden">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
        <path d="M6 6l12 12M18 6L6 18"/>
      </svg>
    </button>

    <div class="border-b border-white/10 px-6 py-6 pr-14 lg:pr-6">
      <a href="room-view.html" class="flex items-center gap-3">
        <svg width="30" height="30" viewBox="0 0 30 30" aria-hidden="true">
          <circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/>
          <circle cx="15" cy="15" r="4" fill="#C69B3D"/>
        </svg>
        <div>
          <p class="font-display text-lg leading-none text-white">Compagnon Billard</p>
          <p class="mt-1 text-xs text-paper/60">Billiard Club 63</p>
        </div>
      </a>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-6">
      <div>
        <p class="nav-group-title">Club</p>
        <ul class="space-y-1 text-sm">
          <li><a href="room-view.html" class="nav-link">Salles &amp; tables</a></li>
          <li><a href="calendar.html" class="nav-link">Calendrier</a></li>
          <li><a href="reservations.html" class="nav-link">Réservations</a></li>
          <li><a href="events.html" class="nav-link">Événements</a></li>
        </ul>
      </div>
      <div>
        <p class="nav-group-title">Administration</p>
        <ul class="space-y-1 text-sm">
          <li><a href="members.html" class="nav-link">Adhérents</a></li>
          <li><a href="inventory.html" class="nav-link">Inventaire</a></li>
          <li><a href="reports.html" class="nav-link">Signalements</a></li>
          <li><a href="room-editor.html" class="nav-link">Éditer une salle</a></li>
        </ul>
      </div>
    </nav>

    <!-- PROFILE & NOTIFICATIONS -->
    <div class="relative border-t border-white/10 px-4 py-4">
      <div id="notifications-panel" class="absolute bottom-full left-3 right-3 mb-2 hidden overflow-hidden rounded-xl border border-line bg-white text-ink shadow-xl">
        <div class="flex items-center justify-between gap-2 border-b border-line px-4 py-3">
          <p class="text-sm font-medium">Notifications</p>
          <button id="notifications-read" type="button" class="whitespace-nowrap text-xs text-felt hover:underline">Marquer comme lu</button>
        </div>
        <ul class="max-h-72 divide-y divide-line overflow-y-auto text-sm">
          <li>
            <a href="members.html" class="flex gap-2.5 px-4 py-3 hover:bg-paper">
              <span class="notification-dot mt-1.5 h-2 w-2 shrink-0 rounded-full bg-pending"></span>
              <span>
                <span class="block font-medium">2 adhésions en attente</span>
                <span class="block text-xs text-ink/45">11/10/2026</span>
              </span>
            </a>
          </li>
          <li>
            <a href="reports.html" class="flex gap-2.5 px-4 py-3 hover:bg-paper">
              <span class="notification-dot mt-1.5 h-2 w-2 shrink-0 rounded-full bg-occupied"></span>
              <span>
                <span class="block font-medium">Nouveau signalement</span>
                <span class="block text-xs text-ink/45">10/10/2026</span>
              </span>
            </a>
          </li>
          <li>
            <a href="inventory.html" class="flex gap-2.5 px-4 py-3 hover:bg-paper">
              <span class="notification-dot mt-1.5 h-2 w-2 shrink-0 rounded-full bg-pending"></span>
              <span>
                <span class="block font-medium">Seuil de stock atteint</span>
                <span class="block text-xs text-ink/45">08/10/2026</span>
              </span>
            </a>
          </li>
        </ul>
      </div>

      <div class="flex items-center gap-2">
        <a href="profile.html" aria-current="page" class="flex min-w-0 flex-1 items-center gap-3 rounded-md px-2 py-1.5 bg-white/10">
          <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brass/90 text-xs font-semibold text-felt-dark">LP</span>
          <span class="truncate text-xs text-white">Laurent Provot</span>
        </a>
        <button id="notifications-toggle" type="button" aria-label="Notifications" aria-controls="notifications-panel" aria-expanded="false" class="relative flex h-9 w-9 shrink-0 items-center justify-center rounded-md text-paper/80 hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brass">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
          </svg>
          <span id="notifications-count" class="absolute right-1 top-1 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-occupied px-1 text-[10px] font-semibold text-white">3</span>
        </button>
      </div>
    </div>
  </aside>

  <div class="lg:pl-64">
    <!-- MOBILE BAR -->
    <div class="sticky top-0 z-20 flex items-center gap-3 bg-felt px-4 py-3 text-paper lg:hidden">
      <button id="menu-open" type="button" aria-label="Ouvrir le menu" aria-controls="sidebar" aria-expanded="false" class="-ml-2 flex h-10 w-10 items-center justify-center rounded-md hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
      <svg width="24" height="24" viewBox="0 0 30 30" aria-hidden="true">
        <circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/>
        <circle cx="15" cy="15" r="4" fill="#C69B3D"/>
      </svg>
      <span class="font-display text-lg leading-none">Compagnon Billard</span>
    </div>

    <!-- HEADER -->
    <header class="page-header">
      <div>
        <h1 class="page-title">Profil</h1>
        <p class="page-subtitle">Consultez et modifiez les informations du compte.</p>
      </div>
    </header>

    <main class="grid items-start gap-6 p-4 sm:p-8 xl:grid-cols-[280px_1fr]">
      <!-- ACCOUNT SUMMARY -->
      <aside class="card p-6 xl:sticky xl:top-6">
        <div class="flex items-center gap-4 xl:flex-col xl:items-start">
          <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-brass/90 font-display text-xl font-semibold text-felt-dark">LP</span>
          <div>
            <p class="font-display text-xl">Laurent Provot</p>
            <p class="text-sm text-ink/50">laurent.provot@mail.fr</p>
          </div>
        </div>

        <dl class="mt-6 space-y-3 text-sm">
          <div class="flex justify-between gap-3">
            <dt class="text-ink/50">Statut</dt>
            <dd><span id="membership-state-badge" class="badge bg-available/15 text-available">Validé</span></dd>
          </div>
          <div class="flex justify-between gap-3">
            <dt class="text-ink/50">Club</dt>
            <dd class="font-medium">Billard Club 63</dd>
          </div>
          <div class="flex justify-between gap-3">
            <dt class="text-ink/50">Adhésion</dt>
            <dd class="font-medium">04/10/2026</dd>
          </div>
        </dl>
      </aside>

      <div class="space-y-6">
        <!-- PERSONAL INFORMATION -->
        <section class="card p-6">
          <h2 class="card-title">Informations personnelles</h2>
          <form class="mt-5 space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
              <div>
                <label for="last-name" class="form-label">Nom</label>
                <input id="last-name" type="text" value="Provot" required class="form-input">
              </div>
              <div>
                <label for="first-name" class="form-label">Prénom</label>
                <input id="first-name" type="text" value="Laurent" required class="form-input">
              </div>
              <div>
                <label for="birth-date" class="form-label">Date de naissance</label>
                <input id="birth-date" type="text" inputmode="numeric" placeholder="jj/mm/aaaa" pattern="\d{2}/\d{2}/\d{4}" title="Format jj/mm/aaaa" value="14/05/1978" class="form-input">
              </div>
              <div>
                <label for="phone-number" class="form-label">Téléphone</label>
                <input id="phone-number" type="tel" value="06 12 34 56 78" class="form-input">
              </div>
              <div class="sm:col-span-2">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input id="email" type="email" value="laurent.provot@mail.fr" required class="form-input">
              </div>
              <div class="sm:col-span-2">
                <label for="street" class="form-label">Rue</label>
                <input id="street" type="text" value="8 place du Breuil" class="form-input">
              </div>
              <div>
                <label for="city" class="form-label">Ville</label>
                <input id="city" type="text" value="Le Puy-en-Velay" class="form-input">
              </div>
              <div>
                <label for="postal-code" class="form-label">Code postal</label>
                <input id="postal-code" type="text" inputmode="numeric" value="43000" class="form-input">
              </div>
            </div>

            <label class="flex cursor-pointer items-center justify-between gap-4 rounded-lg border border-line px-4 py-3">
              <span>
                <span class="block text-sm font-medium">Recevoir les e-mails du club</span>
                <span class="block text-xs text-ink/50">Assemblées générales, tournois et informations du bureau.</span>
              </span>
              <input type="checkbox" checked class="peer sr-only">
              <span class="switch"></span>
            </label>

            <div class="flex justify-end">
              <button type="submit" class="btn-primary">Enregistrer les modifications</button>
            </div>
          </form>
        </section>

        <!-- PASSWORD -->
        <section class="card p-6">
          <h2 class="card-title">Mot de passe</h2>
          <form id="password-form" class="mt-5 space-y-4">
            <div class="grid gap-4 sm:grid-cols-3">
              <div>
                <label for="current-password" class="form-label">Mot de passe actuel</label>
                <input id="current-password" type="password" autocomplete="current-password" required class="form-input">
              </div>
              <div>
                <label for="new-password" class="form-label">Nouveau mot de passe</label>
                <input id="new-password" type="password" autocomplete="new-password" minlength="8" required class="form-input">
              </div>
              <div>
                <label for="confirm-password" class="form-label">Confirmation</label>
                <input id="confirm-password" type="password" autocomplete="new-password" minlength="8" required class="form-input">
              </div>
            </div>
            <p id="password-message" class="hidden text-sm" role="status"></p>
            <div class="flex justify-end">
              <button type="submit" class="btn-primary">Modifier le mot de passe</button>
            </div>
          </form>
        </section>

        <!-- MEMBERSHIP -->
        <section class="card p-6">
          <h2 class="card-title">Adhésion</h2>
          <form id="membership-form" class="mt-5 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-line px-4 py-3.5">
              <div>
                <p class="text-sm font-medium">formulaire-adhesion-provot.pdf</p>
                <p class="text-xs text-ink/40">Déposé le 04/10/2026</p>
              </div>
              <a href="#" target="_blank" rel="noopener" class="btn-edit">Consulter le document</a>
            </div>
            <div>
              <label for="membership-state" class="form-label">État de l'adhésion</label>
              <select id="membership-state" class="form-input">
                <option value="valid" selected>Validé</option>
                <option value="pending">En attente</option>
                <option value="refused">Refusé</option>
              </select>
            </div>
            <div class="flex justify-end">
              <button type="submit" class="btn-primary">Enregistrer l'état</button>
            </div>
          </form>
        </section>

        <!-- RIGHTS -->
        <section class="card p-6">
          <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="card-title">Droits</h2>
          </div>
          <form class="mt-5">
            <div class="divide-y divide-line rounded-lg border border-line">
              <label class="flex cursor-pointer items-center justify-between gap-4 px-4 py-3">
                <span>
                  <span class="block text-sm font-medium">Administratif</span>
                  <span class="block text-xs text-ink/50">Membres, assemblées générales et calendrier.</span>
                </span>
                <input type="checkbox" name="admin" checked class="peer sr-only">
                <span class="switch"></span>
              </label>
              <label class="flex cursor-pointer items-center justify-between gap-4 px-4 py-3">
                <span>
                  <span class="block text-sm font-medium">Organisation de tournois</span>
                  <span class="block text-xs text-ink/50">Retiré uniquement en cas d'abus.</span>
                </span>
                <input type="checkbox" name="tournament" checked class="peer sr-only">
                <span class="switch"></span>
              </label>
            </div>
            <div class="mt-4 flex justify-end">
              <button type="submit" class="btn-primary">Enregistrer les droits</button>
            </div>
          </form>
        </section>

        <!-- ACCOUNT DELETION -->
        <section id="delete-account" class="scroll-mt-20 rounded-xl border border-occupied/30 bg-white p-6">
          <h2 class="font-display text-lg text-occupied">Supprimer le compte</h2>
          <p class="mt-2 max-w-xl text-sm text-ink/60">La suppression est définitive : les informations du compte, son adhésion et ses réservations sont effacées.</p>
          <button id="delete-open" type="button" class="mt-5 btn-danger">Supprimer le compte</button>
        </section>
      </div>
    </main>

    <!-- DELETE CONFIRMATION DIALOG -->
    <dialog id="delete-dialog" class="w-[calc(100%-2rem)] max-w-md rounded-xl p-0 backdrop:bg-ink/50">
      <form method="dialog" class="p-6">
        <h2 class="font-display text-xl">Supprimer ce compte ?</h2>
        <p class="mt-2 text-sm text-ink/60">Cette action est irréversible. Saisissez <strong>SUPPRIMER</strong> pour confirmer.</p>
        <label for="delete-confirmation" class="sr-only">Confirmation</label>
        <input id="delete-confirmation" type="text" autocomplete="off" class="mt-4 form-input">
        <div class="mt-6 flex justify-end gap-3">
          <button type="submit" value="cancel" class="btn-secondary">Annuler</button>
          <button id="delete-confirm" type="submit" value="confirm" class="btn-danger" disabled>Supprimer définitivement</button>
        </div>
      </form>
    </dialog>
  </div>

  <!-- PROFILE SCRIPT -->
  <script>
    const MEMBERSHIP_STATES = {
      valid: { label: 'Validé', classes: 'bg-available/15 text-available' },
      pending: { label: 'En attente', classes: 'bg-pending/15 text-pending' },
      refused: { label: 'Refusé', classes: 'bg-occupied/15 text-occupied' }
    };
    const DELETE_KEYWORD = 'SUPPRIMER';
    const passwordForm = document.getElementById('password-form');
    const passwordMessage = document.getElementById('password-message');
    const deleteDialog = document.getElementById('delete-dialog');
    const deleteConfirmationInput = document.getElementById('delete-confirmation');
    const deleteConfirmButton = document.getElementById('delete-confirm');

    /**
     * Displays a feedback message under the password form.
     *
     * @param {string} text - Message to display.
     * @param {boolean} isError - Whether the message reports an error.
     * @returns {void}
     */
    function showPasswordMessage(text, isError) {
      passwordMessage.textContent = text;
      passwordMessage.classList.remove('hidden');
      passwordMessage.classList.toggle('text-occupied', isError);
      passwordMessage.classList.toggle('text-available', !isError);
    }

    /**
     * Checks that both new password fields match before submitting.
     *
     * @param {SubmitEvent} event - Submit event of the password form.
     * @returns {void}
     */
    function handlePasswordSubmit(event) {
      event.preventDefault();
      const newPassword = document.getElementById('new-password').value;
      const confirmation = document.getElementById('confirm-password').value;

      if (newPassword !== confirmation) {
        showPasswordMessage('Les deux mots de passe ne correspondent pas.', true);
        return;
      }
      showPasswordMessage('Mot de passe modifié.', false);
      passwordForm.reset();
    }

    /**
     * Saves the membership state and mirrors it on the account summary badge.
     *
     * @param {SubmitEvent} event - Submit event of the membership form.
     * @returns {void}
     * Unknown states fall back to "pending" so a member is never shown as validated by mistake.
     */
    function handleMembershipSubmit(event) {
      event.preventDefault();
      const state = document.getElementById('membership-state').value;
      const membershipState = MEMBERSHIP_STATES[state] ?? MEMBERSHIP_STATES.pending;
      const badge = document.getElementById('membership-state-badge');

      badge.textContent = membershipState.label;
      badge.className = `badge ${membershipState.classes}`;
    }

    /**
     * Opens the delete confirmation dialog with an empty, focused input.
     *
     * @returns {void}
     */
    function openDeleteDialog() {
      deleteConfirmationInput.value = '';
      deleteConfirmButton.disabled = true;
      deleteDialog.showModal();
      deleteConfirmationInput.focus();
    }

    passwordForm.addEventListener('submit', handlePasswordSubmit);
    document.getElementById('membership-form').addEventListener('submit', handleMembershipSubmit);
    document.getElementById('delete-open').addEventListener('click', openDeleteDialog);
    deleteConfirmationInput.addEventListener('input', () => {
      deleteConfirmButton.disabled = deleteConfirmationInput.value.trim() !== DELETE_KEYWORD;
    });
  </script>

  <!-- MENU & NOTIFICATIONS SCRIPT -->
  <script>
    (function () {
      const DESKTOP_MIN_WIDTH = 1024;
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('menu-overlay');
      const menuOpenButton = document.getElementById('menu-open');
      const menuCloseButton = document.getElementById('menu-close');
      const notificationsToggle = document.getElementById('notifications-toggle');
      const notificationsPanel = document.getElementById('notifications-panel');
      const notificationsCount = document.getElementById('notifications-count');
      const notificationsReadButton = document.getElementById('notifications-read');

      /**
       * Checks whether the viewport uses the desktop layout.
       *
       * @returns {boolean} True when the sidebar is permanently visible.
       */
      function isDesktop() {
        return window.innerWidth >= DESKTOP_MIN_WIDTH;
      }

      /**
       * Checks whether the mobile side menu is currently open.
       *
       * @returns {boolean} True when the sidebar is slid in on mobile.
       */
      function isMenuOpen() {
        return !sidebar.classList.contains('-translate-x-full');
      }

      /**
       * Opens or closes the mobile side menu.
       *
       * @param {boolean} isOpen - Whether the menu should be visible.
       * @returns {void}
       * Slides the sidebar, toggles the overlay, syncs the ARIA state
       * and locks page scroll while the menu is open.
       */
      function setMenuOpen(isOpen) {
        sidebar.classList.toggle('-translate-x-full', !isOpen);
        overlay.classList.toggle('opacity-0', !isOpen);
        overlay.classList.toggle('pointer-events-none', !isOpen);
        menuOpenButton.setAttribute('aria-expanded', String(isOpen));
        document.body.classList.toggle('overflow-hidden', isOpen && !isDesktop());

        if (isOpen) {
          menuCloseButton.focus();
        } else if (document.activeElement === menuCloseButton) {
          menuOpenButton.focus();
        }
      }

      /**
       * Shows or hides the notifications panel.
       *
       * @param {boolean} isOpen - Whether the panel should be visible.
       * @returns {void}
       */
      function setNotificationsOpen(isOpen) {
        notificationsPanel.classList.toggle('hidden', !isOpen);
        notificationsToggle.setAttribute('aria-expanded', String(isOpen));
      }

      /**
       * Marks every notification as read.
       *
       * @returns {void}
       * Hides the unread counter and the unread dots of the list.
       */
      function markNotificationsAsRead() {
        notificationsCount.classList.add('hidden');
        notificationsPanel.querySelectorAll('.notification-dot').forEach(dot => dot.classList.add('invisible'));
      }

      menuOpenButton.addEventListener('click', () => setMenuOpen(true));
      menuCloseButton.addEventListener('click', () => setMenuOpen(false));
      overlay.addEventListener('click', () => setMenuOpen(false));
      sidebar.querySelectorAll('a').forEach(link => link.addEventListener('click', () => setMenuOpen(false)));

      notificationsToggle.addEventListener('click', event => {
        event.stopPropagation();
        setNotificationsOpen(notificationsPanel.classList.contains('hidden'));
      });
      notificationsReadButton.addEventListener('click', markNotificationsAsRead);

      document.addEventListener('click', event => {
        if (!notificationsPanel.contains(event.target)) {
          setNotificationsOpen(false);
        }
      });

      document.addEventListener('keydown', event => {
        if (event.key !== 'Escape') {
          return;
        }
        setNotificationsOpen(false);
        if (!isDesktop() && isMenuOpen()) {
          setMenuOpen(false);
        }
      });

      window.addEventListener('resize', () => {
        if (isDesktop() && isMenuOpen()) {
          setMenuOpen(false);
        }
      });
    })();
  </script>

</body>

</html>
