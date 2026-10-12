<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Éditer une salle — Compagnon Billard</title>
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
  <style type="text/tailwindcss">
    .table-chip {
      @apply cursor-grab rounded-lg border border-line bg-paper px-3 py-3 text-center font-medium hover:border-felt;
    }

    .opening-hours-input {
      @apply w-24 rounded-md border border-line px-2 py-1 text-right;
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
          <li><a href="room-editor.html" aria-current="page" class="nav-link-active">Éditer une salle</a></li>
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
        <h1 class="page-title">Éditer une salle</h1>
        <p class="page-subtitle">Dessinez le plan de la salle puis positionnez les tables.</p>
      </div>
      <select aria-label="Salle" class="form-input-compact">
        <option>Salle du Puy-en-Velay</option>
        <option>+ Nouvelle salle</option>
      </select>
    </header>

    <main class="grid items-start gap-6 p-4 sm:p-8 lg:grid-cols-[260px_1fr_260px]">
      <!-- TOOLS -->
      <div class="space-y-5">
        <section class="card p-5">
          <h2 class="section-label">1 — Tracer la forme</h2>
          <p class="mb-3 text-xs leading-relaxed text-ink/50">Cliquez sur l'espace de dessin pour placer des points. Chaque point est relié au précédent.</p>
          <div class="flex gap-2">
            <button id="validate-shape" type="button" class="flex-1 rounded-md bg-felt py-2 text-xs font-medium text-white hover:bg-felt-dark">
              Valider <span class="opacity-60">(Entrée)</span>
            </button>
            <button id="cancel-shape" type="button" class="flex-1 rounded-md border border-occupied/30 py-2 text-xs font-medium text-occupied hover:bg-occupied/5">
              Annuler <span class="opacity-60">(Échap)</span>
            </button>
          </div>
        </section>

        <section class="card p-5">
          <h2 class="section-label">2 — Ajouter des tables</h2>
          <p class="mb-3 text-xs text-ink/50">Glissez un type de table sur le plan.</p>
          <div class="grid grid-cols-2 gap-2 text-xs">
            <div draggable="true" data-style="Black Ball" class="table-chip">Black Ball</div>
            <div draggable="true" data-style="Snooker" class="table-chip">Snooker</div>
            <div draggable="true" data-style="Billard américain" class="table-chip">Billard américain</div>
            <div draggable="true" data-style="Billard français" class="table-chip">Billard français</div>
          </div>
        </section>

        <!-- PLACED TABLES -->
        <section class="card p-5">
          <h2 class="section-label">Tables placées</h2>
          <ul id="placed-list" class="space-y-2 text-sm"></ul>
        </section>
      </div>

      <!-- DRAWING CANVAS -->
      <section class="card p-6">
        <p id="canvas-hint" class="mb-3 text-xs text-ink/40"></p>
        <div id="canvas" class="relative h-[480px] w-full overflow-hidden rounded-lg border border-dashed border-line bg-paper">
          <svg class="pointer-events-none absolute inset-0 h-full w-full">
            <polygon id="shape-polygon" points="" fill="#1F4D3D" fill-opacity="0.06" stroke="#1F4D3D" stroke-width="2"/>
            <polyline id="shape-line" points="" fill="none" stroke="#C69B3D" stroke-width="2" stroke-dasharray="4 3"/>
          </svg>
        </div>
      </section>

      <div class="space-y-5">
        <!-- ROOM INFORMATION -->
        <section class="card p-5">
          <h2 class="section-label">Informations de la salle</h2>
          <div class="space-y-3">
            <div>
              <label for="room-name" class="form-label">Nom</label>
              <input id="room-name" type="text" value="Salle du Puy-en-Velay" class="form-input">
            </div>
            <div>
              <label for="room-street" class="form-label">Rue</label>
              <input id="room-street" type="text" value="12 rue des Tanneries" class="form-input">
            </div>
            <div>
              <label for="room-city" class="form-label">Ville</label>
              <input id="room-city" type="text" value="Le Puy-en-Velay" class="form-input">
            </div>
            <div>
              <label for="room-postal-code" class="form-label">Code postal</label>
              <input id="room-postal-code" type="text" inputmode="numeric" value="43000" class="form-input">
            </div>
          </div>
        </section>

        <!-- OPENING HOURS -->
        <section class="card p-5">
          <h2 class="section-label">Horaires d'ouverture</h2>
          <div class="space-y-2 text-xs">
            <div class="flex items-center justify-between">
              <label for="hours-monday" class="text-ink/60">Lundi</label>
              <input id="hours-monday" type="text" value="10h – 23h" class="opening-hours-input">
            </div>
            <div class="flex items-center justify-between">
              <label for="hours-tuesday" class="text-ink/60">Mardi</label>
              <input id="hours-tuesday" type="text" value="10h – 23h" class="opening-hours-input">
            </div>
            <div class="flex items-center justify-between">
              <label for="hours-wednesday" class="text-ink/60">Mercredi</label>
              <input id="hours-wednesday" type="text" value="10h – 23h" class="opening-hours-input">
            </div>
            <div class="flex items-center justify-between">
              <label for="hours-thursday" class="text-ink/60">Jeudi</label>
              <input id="hours-thursday" type="text" value="10h – 23h" class="opening-hours-input">
            </div>
            <div class="flex items-center justify-between">
              <label for="hours-friday" class="text-ink/60">Vendredi</label>
              <input id="hours-friday" type="text" value="10h – 23h" class="opening-hours-input">
            </div>
            <div class="flex items-center justify-between">
              <label for="hours-saturday" class="text-ink/60">Samedi</label>
              <input id="hours-saturday" type="text" value="9h – 20h" class="opening-hours-input">
            </div>
            <div class="flex items-center justify-between">
              <label for="hours-sunday" class="text-ink/60">Dimanche</label>
              <input id="hours-sunday" type="text" value="9h – 20h" class="opening-hours-input">
            </div>
          </div>
        </section>
      </div>
    </main>
  </div>

  <!-- ROOM EDITOR SCRIPT -->
  <script>
    const TABLE_WIDTH = 64;
    const TABLE_HEIGHT = 36;
    const MIN_SHAPE_POINTS = 3;
    const HINTS = {
      start: 'Cliquez pour commencer à dessiner le contour de la salle.',
      drawing: count => `${count} point(s) placé(s) — Entrée pour valider, Échap pour annuler.`,
      validated: 'Forme validée. Glissez des tables depuis le panneau de gauche.',
      tooFewPoints: `Placez au moins ${MIN_SHAPE_POINTS} points avant de valider.`,
      touchPlace: style => `Touchez le plan pour placer : ${style}`,
      touchPlaced: 'Table placée. Touchez un autre type pour en ajouter une.'
    };
    const EMPTY_LIST_HTML = '<li class="text-xs text-ink/40">Aucune table placée pour le moment.</li>';

    const canvas = document.getElementById('canvas');
    const shapePolygon = document.getElementById('shape-polygon');
    const shapeLine = document.getElementById('shape-line');
    const hint = document.getElementById('canvas-hint');
    const placedList = document.getElementById('placed-list');
    const tableChips = document.querySelectorAll('.table-chip');
    const isTouchDevice = window.matchMedia('(pointer: coarse)').matches;

    let shapePoints = [];
    let isShapeValidated = false;
    let draggedStyle = null;
    let touchStyle = null;
    let tableCount = 0;

    /**
     * Converts a pointer event into coordinates relative to the canvas.
     *
     * @param {MouseEvent|DragEvent} event - Event fired on the canvas.
     * @returns {{x: number, y: number}} Rounded position in pixels.
     */
    function getCanvasPosition(event) {
      const rect = canvas.getBoundingClientRect();
      return {
        x: Math.round(event.clientX - rect.left),
        y: Math.round(event.clientY - rect.top)
      };
    }

    /**
     * Redraws the room outline from the placed points.
     *
     * @returns {void}
     * The dashed line is only shown while the shape is still being drawn.
     */
    function renderShape() {
      const pointsAttribute = shapePoints.map(point => `${point.x},${point.y}`).join(' ');
      shapePolygon.setAttribute('points', pointsAttribute);
      shapeLine.setAttribute('points', isShapeValidated ? '' : pointsAttribute);
    }

    /**
     * Adds a point to the outline while the shape is not validated.
     *
     * @param {{x: number, y: number}} position - Position of the new point.
     * @returns {void}
     */
    function addShapePoint(position) {
      if (isShapeValidated) {
        return;
      }
      shapePoints.push(position);
      renderShape();
      hint.textContent = HINTS.drawing(shapePoints.length);
    }

    /**
     * Validates the outline when it has enough points to form a surface.
     *
     * @returns {void}
     */
    function validateShape() {
      if (shapePoints.length < MIN_SHAPE_POINTS) {
        hint.textContent = HINTS.tooFewPoints;
        return;
      }
      isShapeValidated = true;
      renderShape();
      hint.textContent = HINTS.validated;
    }

    /**
     * Clears the outline so it can be drawn again.
     *
     * @returns {void}
     */
    function cancelShape() {
      shapePoints = [];
      isShapeValidated = false;
      renderShape();
      hint.textContent = HINTS.start;
    }

    /**
     * Highlights the table type chosen on touch devices.
     *
     * @param {HTMLElement|null} activeChip - Chip to highlight, or null to clear the highlight.
     * @returns {void}
     */
    function highlightChip(activeChip) {
      tableChips.forEach(chip => {
        const isActive = chip === activeChip;
        chip.classList.toggle('border-felt', isActive);
        chip.classList.toggle('bg-felt/10', isActive);
      });
    }

    /**
     * Shows the empty message when no table is placed.
     *
     * @returns {void}
     */
    function renderEmptyListIfNeeded() {
      if (!placedList.querySelector('[data-table-id]')) {
        placedList.innerHTML = EMPTY_LIST_HTML;
      }
    }

    /**
     * Creates the list entry of a placed table with its remove button.
     *
     * @param {string} tableId - Label of the table (T1, T2…).
     * @param {string} style - Table style.
     * @param {HTMLElement} tableElement - Table drawn on the canvas.
     * @returns {HTMLLIElement} List entry.
     */
    function createListItem(tableId, style, tableElement) {
      const item = document.createElement('li');
      item.dataset.tableId = tableId;
      item.className = 'flex items-center justify-between rounded-lg border border-line px-3 py-2';
      item.innerHTML = `
        <span>
          <span class="font-medium">${tableId}</span>
          <span class="text-ink/40">— ${style}</span>
        </span>
        <button type="button" class="text-xs text-occupied hover:underline">Retirer</button>
      `;
      item.querySelector('button').addEventListener('click', () => {
        tableElement.remove();
        item.remove();
        renderEmptyListIfNeeded();
      });
      return item;
    }

    /**
     * Places a table on the canvas, centered on the given position.
     *
     * @param {string} style - Table style (Black Ball, Snooker…).
     * @param {{x: number, y: number}} position - Center of the table in canvas pixels.
     * @returns {void}
     * The position is stored in data-pos-x / data-pos-y to match BILLARD_TABLE.posX / posY.
     */
    function addTable(style, position) {
      tableCount++;
      const tableId = `T${tableCount}`;
      const tableElement = document.createElement('div');

      tableElement.className = 'absolute flex items-center justify-center rounded-lg border-2 border-felt bg-felt/10 text-[11px] font-medium text-felt-dark';
      tableElement.style.width = `${TABLE_WIDTH}px`;
      tableElement.style.height = `${TABLE_HEIGHT}px`;
      tableElement.style.left = `${position.x - TABLE_WIDTH / 2}px`;
      tableElement.style.top = `${position.y - TABLE_HEIGHT / 2}px`;
      tableElement.dataset.posX = position.x;
      tableElement.dataset.posY = position.y;
      tableElement.dataset.style = style;
      tableElement.title = style;
      tableElement.textContent = tableId;
      canvas.appendChild(tableElement);

      placedList.querySelector('li:not([data-table-id])')?.remove();
      placedList.appendChild(createListItem(tableId, style, tableElement));
    }

    /**
     * Handles a click or tap on the canvas.
     *
     * @param {MouseEvent} event - Click event.
     * @returns {void}
     * Clicks on an existing table are ignored. On touch devices, a pending table type
     * is placed first; otherwise the click draws the outline.
     */
    function handleCanvasClick(event) {
      if (event.target.closest('[data-pos-x]')) {
        return;
      }
      const position = getCanvasPosition(event);

      if (isTouchDevice && touchStyle) {
        addTable(touchStyle, position);
        touchStyle = null;
        highlightChip(null);
        hint.textContent = HINTS.touchPlaced;
        return;
      }
      addShapePoint(position);
    }

    tableChips.forEach(chip => {
      chip.addEventListener('dragstart', () => {
        draggedStyle = chip.dataset.style;
      });

      if (isTouchDevice) {
        chip.addEventListener('click', () => {
          touchStyle = chip.dataset.style;
          highlightChip(chip);
          hint.textContent = HINTS.touchPlace(touchStyle);
        });
      }
    });

    canvas.addEventListener('click', handleCanvasClick);
    canvas.addEventListener('dragover', event => event.preventDefault());
    canvas.addEventListener('drop', event => {
      event.preventDefault();
      if (draggedStyle) {
        addTable(draggedStyle, getCanvasPosition(event));
        draggedStyle = null;
      }
    });

    document.getElementById('validate-shape').addEventListener('click', validateShape);
    document.getElementById('cancel-shape').addEventListener('click', cancelShape);
    document.addEventListener('keydown', event => {
      if (event.target.closest('input, textarea, select, button, a')) {
        return;
      }
      if (event.key === 'Enter') {
        validateShape();
      } else if (event.key === 'Escape') {
        cancelShape();
      }
    });

    hint.textContent = HINTS.start;
    renderEmptyListIfNeeded();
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
