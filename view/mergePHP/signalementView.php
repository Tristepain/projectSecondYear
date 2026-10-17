<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signalements — Compagnon Billard</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
  tailwind.config = {
    theme: { extend: {
      colors: {
        felt: { DEFAULT:'#1F4D3D', light:'#2C6650', dark:'#153A2D' },
        brass: { DEFAULT:'#C69B3D', light:'#E2C784' },
        wood: '#7A4B28', ink: '#1C1F1D', paper: '#FAF9F5', line: '#E4E1D8',
        available:'#2F8F5B', occupied:'#C0392B', pending:'#C69B3D', outoforder:'#8C8C88'
      },
      fontFamily: { display: ['Fraunces','serif'], sans: ['Inter','sans-serif'] }
    }}
  }
</script>
<style>body{font-family:'Inter',sans-serif;}</style>
</head>
<!-- h-screen et overflow-hidden sur le body empêchent le scroll général de la fenêtre -->
<body class="bg-paper text-ink h-screen overflow-hidden">
<div class="flex h-full w-full">

  <!-- Sidebar -->
  <aside class="w-64 shrink-0 bg-felt text-paper/90 flex flex-col h-full">
    <div class="px-6 py-6 border-b border-white/10">
      <div class="flex items-center gap-3">
        <svg width="30" height="30" viewBox="0 0 30 30"><circle cx="15" cy="15" r="13" fill="none" stroke="#C69B3D" stroke-width="2"/><circle cx="15" cy="15" r="4" fill="#C69B3D"/></svg>
        <div><p class="font-display text-lg leading-none text-white">Compagnon Billard</p><p class="text-xs text-paper/60 mt-1">Billiard Club 63</p></div>
      </div>
    </div>
    <nav class="flex-1 px-3 py-6 space-y-6 overflow-y-auto">
      <div>
        <p class="px-3 text-xs font-semibold uppercase tracking-wide text-paper/40 mb-2">Club</p>
        <ul class="space-y-1 text-sm">
          <li><a href="salle-consultation.html" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Salles &amp; tables</a></li>
          <li><a href="reservation.html" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Réservations</a></li>
          <li><a href="calendrier.html" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Calendrier</a></li>
        </ul>
      </div>
      <div>
        <p class="px-3 text-xs font-semibold uppercase tracking-wide text-paper/40 mb-2">Administration</p>
        <ul class="space-y-1 text-sm">
          <li><a href="adherentView.php" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Adhérents</a></li>
          <li><a href="signalementView.php" class="flex items-center px-3 py-2 rounded-md bg-white/10 text-white font-medium">Signalements</a></li>
          <li><a href="inventaireView.php" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Inventaire</a></li>
          <li><a href="salle-edition.html" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Éditer une salle</a></li>
        </ul>
      </div>
    </nav>
    <div class="px-4 py-4 border-t border-white/10">
      <div class="flex items-center gap-3 px-2">
        <div class="h-8 w-8 rounded-full bg-brass/90 flex items-center justify-center text-felt-dark text-xs font-semibold">LP</div>
        <div class="text-xs leading-tight"><p class="text-white">Laurent Provot</p><p class="text-paper/50">Président · Droits admin</p></div>
      </div>
    </div>
  </aside>

  <!-- Main Content Area -->
  <div class="flex-1 flex flex-col min-w-0 h-full">
    <header class="border-b border-line bg-white px-8 py-5 shrink-0">
      <h1 class="font-display text-2xl">Signalements</h1>
      <p class="text-sm text-ink/45 mt-0.5">Problèmes remontés par les adhérents sur les tables et le matériel.</p>
    </header>

    <!-- Le conteneur main prend exactement la hauteur restante et s'interdit de déborder -->
        <main class="flex-1 p-8 overflow-hidden bg-paper">
      <!-- Remplacement de items-start pour forcer les colonnes à s'étirer sur 100% de la hauteur -->
      <div class="grid md:grid-cols-3 gap-5 h-full">

        <!-- Colonne : Nouveau -->
        <!-- Remplacement de max-h-full par h-full pour fixer la hauteur de la boîte -->
        <div class="flex flex-col h-full bg-white rounded-xl border border-line p-4 shadow-sm min-h-0">
          <!-- Titre fixe -->
          <div class="flex items-center justify-between mb-4 shrink-0">
            <p class="text-sm font-semibold flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-occupied"></span>Nouveau</p>
            <span class="text-xs text-ink/40">2</span>
          </div>
          <!-- Conteneur interne des cartes avec scroll activé -->
          <div class="space-y-3 overflow-y-auto flex-1 pr-1 -mr-1 min-h-0">
            <?php for($i=0; $i<10; $i++){?>
                <div class="bg-paper rounded-lg border border-line/60 p-4">
                <p class="text-sm font-medium">Table 4 — Tapis déchiré</p>
                <p class="text-xs text-ink/50 mt-1">Le tapis est déchiré près de la bande gauche, gêne le jeu.</p>
                <div class="flex items-center justify-between mt-3 text-xs text-ink/40">
                    <span>Nathan Blanc</span><span>Aujourd'hui, 14h20</span>
                </div>
                <button class="mt-3 w-full text-xs font-medium text-felt border border-felt/30 bg-white rounded-md py-1.5 hover:bg-felt/5 transition-colors">Prendre en charge</button>
                </div>
                <div class="bg-paper rounded-lg border border-line/60 p-4">
                <p class="text-sm font-medium">Table 2 — Bille manquante</p>
                <p class="text-xs text-ink/50 mt-1">Il manque la bille n°7 dans le jeu de la table.</p>
                <div class="flex items-center justify-between mt-3 text-xs text-ink/40">
                    <span>Élodie Girard</span><span>Hier, 20h05</span>
                </div>
                <button class="mt-3 w-full text-xs font-medium text-felt border border-felt/30 bg-white rounded-md py-1.5 hover:bg-felt/5 transition-colors">Prendre en charge</button>
                </div>
                <?php }?>
          </div>
        </div>

        <!-- Colonne : En cours -->
        <div class="flex flex-col h-full bg-white rounded-xl border border-line p-4 shadow-sm min-h-0">
          <!-- Titre fixe -->
          <div class="flex items-center justify-between mb-4 shrink-0">
            <p class="text-sm font-semibold flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-pending"></span>En cours</p>
            <span class="text-xs text-ink/40">1</span>
          </div>
          <!-- Conteneur interne des cartes avec scroll activé -->
          <div class="space-y-3 overflow-y-auto flex-1 pr-1 -mr-1 min-h-0">
            <?php for($i=0; $i<10; $i++){?>
                <div class="bg-paper rounded-lg border border-line/60 p-4">
                <p class="text-sm font-medium">Table 4 — Pied instable</p>
                <p class="text-xs text-ink/50 mt-1">La table bouge légèrement lors des coups appuyés.</p>
                <div class="flex items-center justify-between mt-3 text-xs text-ink/40">
                    <span>Marc Petit</span><span>18 sept.</span>
                </div>
                <p class="mt-2 text-xs text-wood bg-brass/10 rounded-md px-2.5 py-1.5">Pris en charge par L. Provot — pièce commandée</p>
                <button class="mt-3 w-full text-xs font-medium text-white bg-felt rounded-md py-1.5 hover:bg-felt-dark transition-colors">Marquer résolu</button>
                </div>
            <?php }?>

          </div>
        </div>

        <!-- Colonne : Résolu -->
        <div class="flex flex-col h-full bg-white rounded-xl border border-line p-4 shadow-sm min-h-0">
          <!-- Titre fixe -->
          <div class="flex items-center justify-between mb-4 shrink-0">
            <p class="text-sm font-semibold flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-available"></span>Résolu</p>
            <span class="text-xs text-ink/40">1</span>
          </div>
          <!-- Conteneur interne des cartes avec scroll activé -->
          <div class="space-y-3 overflow-y-auto flex-1 pr-1 -mr-1 min-h-0">
            <div class="bg-paper rounded-lg border border-line/60 p-4 opacity-70">
              <p class="text-sm font-medium">Table 6 — Queue fendue</p>
              <p class="text-xs text-ink/50 mt-1">Queue de billard n°3 remplacée par le matériel de réserve.</p>
              <div class="flex items-center justify-between mt-3 text-xs text-ink/40">
                <span>Camille Faure</span><span>12 sept.</span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </main>

  </div>

</div>
</body>
</html>
