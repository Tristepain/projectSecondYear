<!DOCTYPE html>
<html lang="fr">

<head>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Événements — Compagnon Billard</title>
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
          <li><a href="events.html" aria-current="page" class="nav-link-active">Événements</a></li>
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
        <a href="profile.html" class="flex min-w-0 flex-1 items-center gap-3 rounded-md px-2 py-1.5 hover:bg-white/5">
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
        <h1 class="page-title">Créer un événement</h1>
        <p class="page-subtitle">Organisez un tournoi ou une assemblée générale.</p>
      </div>
    </header>

    <main class="grid items-start gap-6 p-4 sm:p-8 xl:grid-cols-[1fr_340px]">
      <!-- EVENT FORM -->
      <form class="card space-y-8 p-6">
        <fieldset>
          <legend class="form-label">Type d'événement</legend>
          <div class="grid gap-3 sm:grid-cols-2">
            <label class="flex cursor-pointer gap-3 rounded-lg border border-line p-4 has-[:checked]:border-felt has-[:checked]:bg-felt/5">
              <input type="radio" name="event-type" value="tournament" checked class="mt-0.5 accent-felt">
              <span>
                <span class="block text-sm font-medium">Tournoi</span>
                <span class="block text-xs text-ink/50">Ouvert à tous les adhérents validés.</span>
              </span>
            </label>
            <label class="flex cursor-pointer gap-3 rounded-lg border border-line p-4 has-[:checked]:border-felt has-[:checked]:bg-felt/5">
              <input type="radio" name="event-type" value="assembly" class="mt-0.5 accent-felt">
              <span>
                <span class="block text-sm font-medium">Assemblée générale</span>
                <span class="block text-xs text-ink/50">Réservé aux administrateurs.</span>
              </span>
            </label>
          </div>
        </fieldset>

        <fieldset class="grid gap-4 sm:grid-cols-2">
          <legend class="sr-only">Créneau</legend>
          <div class="sm:col-span-2">
            <label for="room" class="form-label">Salle</label>
            <select id="room" class="form-input">
              <option>Salle du Puy-en-Velay</option>
              <option>Salle d'Yssingeaux</option>
            </select>
          </div>
          <div>
            <label for="date" class="form-label">Date</label>
            <input id="date" type="text" inputmode="numeric" placeholder="jj/mm/aaaa" pattern="\d{2}/\d{2}/\d{4}" title="Format jj/mm/aaaa" required class="form-input">
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label for="start-time" class="form-label">Début</label>
              <input id="start-time" type="time" value="19:00" required class="form-input">
            </div>
            <div>
              <label for="duration" class="form-label">Durée</label>
              <select id="duration" class="form-input">
                <option value="60">1 h</option>
                <option value="120">2 h</option>
                <option value="180" selected>3 h</option>
                <option value="240">4 h</option>
              </select>
            </div>
          </div>
        </fieldset>

        <fieldset data-event-type="tournament" class="border-t border-line pt-6">
          <legend class="sr-only">Tables utilisées</legend>
          <p class="form-label" aria-hidden="true">Tables utilisées</p>
          <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 2xl:grid-cols-3">
            <label class="form-choice">
              <input type="checkbox" name="tables" value="1" class="accent-felt">
              T1 · Black Ball
            </label>
            <label class="form-choice">
              <input type="checkbox" name="tables" value="2" class="accent-felt">
              T2 · Black Ball
            </label>
            <label class="form-choice">
              <input type="checkbox" name="tables" value="3" class="accent-felt">
              T3 · Snooker
            </label>
            <label class="form-choice text-ink/40">
              <input type="checkbox" name="tables" value="4" disabled class="accent-felt">
              T4 · Billard américain (hors service)
            </label>
            <label class="form-choice">
              <input type="checkbox" name="tables" value="5" class="accent-felt">
              T5 · Billard français
            </label>
            <label class="form-choice">
              <input type="checkbox" name="tables" value="6" class="accent-felt">
              T6 · Black Ball
            </label>
          </div>
          <p class="mt-2 text-xs text-ink/45">Les tables cochées sont réservées automatiquement sur le créneau du tournoi.</p>
        </fieldset>

        <fieldset data-event-type="assembly" class="hidden space-y-4 border-t border-line pt-6" disabled>
          <legend class="sr-only">Assemblée générale</legend>
          <div>
            <label for="assembly-name" class="form-label">Titre</label>
            <input id="assembly-name" type="text" placeholder="Ex. Organisation du club" required class="form-input">
          </div>
          <div class="space-y-2">
            <p class="text-sm font-medium text-ink/80">Informer les adhérents</p>
            <label class="flex items-center gap-2 text-sm text-ink/70">
              <input type="checkbox" checked class="accent-felt">
              Notification sur l'application mobile
            </label>
            <label class="flex items-center gap-2 text-sm text-ink/70">
              <input type="checkbox" checked class="accent-felt">
              E-mail
            </label>
          </div>
        </fieldset>

        <div class="flex flex-wrap justify-end gap-3 border-t border-line pt-6">
          <a href="calendar.html" class="btn-secondary">Annuler</a>
          <button type="submit" class="btn-primary">Créer l'événement</button>
        </div>
      </form>

      <!-- UPCOMING EVENTS -->
      <section class="card">
        <div class="border-b border-line px-5 py-4">
          <h2 class="card-title">Prochains événements</h2>
        </div>
        <ul class="divide-y divide-line">
          <li class="flex items-start justify-between gap-3 px-5 py-4">
            <div>
              <p class="text-sm font-medium">Tournoi · Tables 1, 2, 5</p>
              <p class="mt-0.5 text-xs text-ink/60">17/10/2026 · 14h00 – 18h00</p>
              <p class="text-xs text-ink/40">Salle du Puy-en-Velay</p>
            </div>
            <button type="button" class="btn-delete">Annuler</button>
          </li>
          <li class="flex items-start justify-between gap-3 px-5 py-4">
            <div>
              <p class="text-sm font-medium">Assemblée générale ordinaire</p>
              <p class="mt-0.5 text-xs text-ink/60">06/11/2026 · 19h00 – 21h00</p>
              <p class="text-xs text-ink/40">Salle du Puy-en-Velay</p>
            </div>
            <button type="button" class="btn-delete">Annuler</button>
          </li>
        </ul>
      </section>
    </main>
  </div>

  <!-- EVENT FORM SCRIPT -->
  <script>
    const typeInputs = document.querySelectorAll('input[name="event-type"]');
    const typeFieldsets = document.querySelectorAll('fieldset[data-event-type]');

    /**
     * Shows the fields specific to the chosen event type.
     *
     * @param {string} eventType - "tournament" or "assembly".
     * @returns {void}
     * Hidden fieldsets are also disabled so their fields are not submitted with the form.
     */
    function showFieldsFor(eventType) {
      typeFieldsets.forEach(fieldset => {
        const isActive = fieldset.dataset.eventType === eventType;
        fieldset.classList.toggle('hidden', !isActive);
        fieldset.disabled = !isActive;
      });
    }

    typeInputs.forEach(input => {
      input.addEventListener('change', () => showFieldsFor(input.value));
    });

    showFieldsFor(document.querySelector('input[name="event-type"]:checked').value);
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
