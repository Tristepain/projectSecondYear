<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventaire — Compagnon Billard</title>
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
<body class="bg-paper text-ink">
<div class="flex min-h-screen">

  <aside class="w-64 shrink-0 bg-felt text-paper/90 flex flex-col">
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
          <li><a href="signalementView.php" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Signalements</a></li>
          <li><a href="inventaireView.php" class="flex items-center px-3 py-2 rounded-md bg-white/10 text-white font-medium">Inventaire</a></li>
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

  <div class="flex-1 min-w-0">
    <header class="border-b border-line bg-white px-8 py-5 flex items-center justify-between">
      <div>
        <h1 class="font-display text-2xl">Inventaire</h1>
        <p class="text-sm text-ink/45 mt-0.5">Matériel, stocks et seuils d'alerte du club.</p>
      </div>
      <button class="rounded-lg bg-felt text-paper text-sm font-medium px-4 py-2 hover:bg-felt-dark transition-colors">+ Ajouter un article</button>
    </header>

    <main class="p-8 space-y-6">

  <div class="rounded-xl border border-pending/30 bg-pending/10 px-5 py-4 flex items-center gap-2">
    <span class="h-2 w-2 rounded-full bg-pending"></span>
    <p class="text-sm text-felt-dark"><span class="font-semibold">Bleus</span> et <span class="font-semibold">tapis de rechange</span> ont atteint leur seuil minimum — un réapprovisionnement est recommandé.</p>
  </div>

  <div class="bg-white rounded-xl border border-line overflow-hidden">
    
    <div class="max-h-[400px] overflow-y-auto overflow-x-auto w-full">
      <!-- Augmentation légère de min-w pour accueillir la troisième action sans compression -->
      <table class="w-full text-sm min-w-[920px] border-collapse">
        <thead class="text-left text-xs uppercase tracking-wide text-ink/40 bg-paper sticky top-0 z-10 shadow-[inset_0_-1px_0_rgba(0,0,0,0.05)]">
          <tr>
            <th class="px-6 py-3 font-medium bg-paper">Article</th>
            <th class="px-6 py-3 font-medium bg-paper">Catégorie</th>
            <th class="px-6 py-3 font-medium bg-paper">Stock</th>
            <th class="px-6 py-3 font-medium bg-paper">État</th>
            <th class="px-6 py-3 font-medium bg-paper">Prix d'achat</th>
            <th class="px-6 py-3 bg-paper"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-line">

        <?php for($i=0; $i<3; $i++){?>

          <!-- Cas 1 : Modifier + Supprimer -->
          <tr>
            <td class="px-6 py-3.5 font-medium whitespace-nowrap">Jeu de boules — pool</td>
            <td class="px-6 py-3.5 text-ink/60">Boules</td>
            <td class="px-6 py-3.5 w-48">
              <div class="flex items-center gap-2"><div class="flex-1 h-1.5 rounded-full bg-line overflow-hidden"><div class="h-full bg-available" style="width:80%"></div></div><span class="text-xs text-ink/50">8 / 10</span></div>
            </td>
            <td class="px-6 py-3.5"><span class="text-xs font-medium px-2.5 py-1 rounded-full bg-available/15 text-available">Fonctionnel</span></td>
            <td class="px-6 py-3.5 text-ink/60">45,00 €</td>
            <td class="px-6 py-3.5 text-right">
              <div class="flex justify-end gap-4 whitespace-nowrap">
                <button class="text-xs font-medium text-felt hover:underline">Modifier</button>
                <button class="text-xs font-medium text-red-500 hover:text-red-700 hover:underline">Supprimer</button>
              </div>
            </td>
          </tr>

          <!-- Cas 2 : Réapprovisionner + Modifier + Supprimer -->
          <tr>
            <td class="px-6 py-3.5 font-medium whitespace-nowrap">Bleus de queue</td>
            <td class="px-6 py-3.5 text-ink/60">Accessoires</td>
            <td class="px-6 py-3.5 w-48">
              <div class="flex items-center gap-2"><div class="flex-1 h-1.5 rounded-full bg-line overflow-hidden"><div class="h-full bg-pending" style="width:15%"></div></div><span class="text-xs text-ink/50">3 / 20</span></div>
            </td>
            <td class="px-6 py-3.5"><span class="text-xs font-medium px-2.5 py-1 rounded-full bg-pending/15 text-pending">Seuil atteint</span></td>
            <td class="px-6 py-3.5 text-ink/60">0,80 €</td>
            <td class="px-6 py-3.5 text-right">
              <div class="flex justify-end gap-4 whitespace-nowrap">
                <button class="text-xs font-medium text-felt hover:underline">Réapprovisionner</button>
                <button class="text-xs font-medium text-felt hover:underline">Modifier</button>
                <button class="text-xs font-medium text-red-500 hover:text-red-700 hover:underline">Supprimer</button>
              </div>
            </td>
          </tr>

          <!-- Cas 3 : Réapprovisionner + Modifier + Supprimer -->
          <tr>
            <td class="px-6 py-3.5 font-medium whitespace-nowrap">Tapis de rechange</td>
            <td class="px-6 py-3.5 text-ink/60">Tapis</td>
            <td class="px-6 py-3.5 w-48">
              <div class="flex items-center gap-2"><div class="flex-1 h-1.5 rounded-full bg-line overflow-hidden"><div class="h-full bg-pending" style="width:20%"></div></div><span class="text-xs text-ink/50">1 / 5</span></div>
            </td>
            <td class="px-6 py-3.5"><span class="text-xs font-medium px-2.5 py-1 rounded-full bg-pending/15 text-pending">Seuil atteint</span></td>
            <td class="px-6 py-3.5 text-ink/60">180,00 €</td>
            <td class="px-6 py-3.5 text-right">
              <div class="flex justify-end gap-4 whitespace-nowrap">
                <button class="text-xs font-medium text-felt hover:underline">Réapprovisionner</button>
                <button class="text-xs font-medium text-felt hover:underline">Modifier</button>
                <button class="text-xs font-medium text-red-500 hover:text-red-700 hover:underline">Supprimer</button>
              </div>
            </td>
          </tr>

          <!-- Cas 4 : Voir le signalement + Modifier + Supprimer -->
          <tr>
            <td class="px-6 py-3.5 font-medium whitespace-nowrap">Table 4 — Billard américain</td>
            <td class="px-6 py-3.5 text-ink/60">Tables</td>
            <td class="px-6 py-3.5 w-48">
              <div class="flex items-center gap-2"><div class="flex-1 h-1.5 rounded-full bg-line overflow-hidden"><div class="h-full bg-outoforder" style="width:100%"></div></div><span class="text-xs text-ink/50">1 / 1</span></div>
            </td>
            <td class="px-6 py-3.5"><span class="text-xs font-medium px-2.5 py-1 rounded-full bg-outoforder/15 text-outoforder">Hors service</span></td>
            <td class="px-6 py-3.5 text-ink/60">2 400,00 €</td>
            <td class="px-6 py-3.5 text-right">
              <div class="flex justify-end gap-4 whitespace-nowrap">
                <button class="text-xs font-medium text-occupied hover:underline">Voir le signalement</button>
                <button class="text-xs font-medium text-felt hover:underline">Modifier</button>
                <button class="text-xs font-medium text-red-500 hover:text-red-700 hover:underline">Supprimer</button>
              </div>
            </td>
          </tr>

          <!-- Cas 5 : Modifier + Supprimer -->
          <tr>
            <td class="px-6 py-3.5 font-medium whitespace-nowrap">Queues de billard</td>
            <td class="px-6 py-3.5 text-ink/60">Accessoires</td>
            <td class="px-6 py-3.5 w-48">
              <div class="flex items-center gap-2"><div class="flex-1 h-1.5 rounded-full bg-line overflow-hidden"><div class="h-full bg-available" style="width:70%"></div></div><span class="text-xs text-ink/50">14 / 20</span></div>
            </td>
            <td class="px-6 py-3.5"><span class="text-xs font-medium px-2.5 py-1 rounded-full bg-available/15 text-available">Fonctionnel</span></td>
            <td class="px-6 py-3.5 text-ink/60">38,00 €</td>
            <td class="px-6 py-3.5 text-right">
              <div class="flex justify-end gap-4 whitespace-nowrap">
                <button class="text-xs font-medium text-felt hover:underline">Modifier</button>
                <button class="text-xs font-medium text-red-500 hover:text-red-700 hover:underline">Supprimer</button>
              </div>
            </td>
          </tr>
          <?php }?>
        </tbody>
      </table>
    </div>
    
  </div>

  <p class="text-xs text-ink/40 max-w-2xl">Un seuil minimum peut être défini pour chaque article consommable. Lorsque le stock disponible atteint ce seuil, l'application signale qu'un réapprovisionnement est nécessaire.</p>
</main>





  </div>
</div>
</body>
</html>
