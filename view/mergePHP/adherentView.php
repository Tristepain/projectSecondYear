<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Adhérents — Compagnon Billard</title>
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

  <!-- Sidebar -->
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
          <li><a href="adherentView.php" class="flex items-center px-3 py-2 rounded-md bg-white/10 text-white font-medium">Adhérents</a></li>
          <li><a href="signalementView.php" class="flex items-center px-3 py-2 rounded-md text-paper/70 hover:bg-white/5 hover:text-white transition-colors">Signalements</a></li>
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

  <!-- Main Content Wrapper -->
  <div class="flex-1 min-w-0">
    <header class="border-b border-line bg-white px-8 py-5">
      <h1 class="font-display text-2xl">Adhérents</h1>
      <p class="text-sm text-ink/45 mt-0.5">Validez les adhésions et gérez les droits des utilisateurs.</p>
    </header>

    <main class="p-8 space-y-6">

      <!-- Pending banner -->
      <div class="rounded-xl border border-pending/30 bg-pending/10 px-5 py-4 flex items-center justify-between">
        <p class="text-sm text-felt-dark"><span class="font-semibold"><?=$nbNew?> adhérent(s)</span> en attente de vérification du paiement par le trésorier.</p>
      </div>

      <!-- Tabs and Search -->
      <div class="flex items-center gap-2">
        <button class="text-sm font-medium px-4 py-2 rounded-lg bg-felt text-white">Tous <?=$nbAdherents?></button>
        <button class="text-sm font-medium px-4 py-2 rounded-lg bg-white border border-line text-ink/60 hover:bg-paper">En attente (<?=$nbNew?>)</button>
        <button class="text-sm font-medium px-4 py-2 rounded-lg bg-white border border-line text-ink/60 hover:bg-paper">Validés (<?=$nbMember?>)</button>
        <input type="text" placeholder="Rechercher un adhérent…" class="ml-auto w-64 rounded-lg border border-line bg-white px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-felt/30">
      </div>

      <!-- Table Section -->
            <!-- Table Section -->
      <div id="pending" class="bg-white rounded-xl border border-line overflow-hidden flex flex-col max-h-[calc(100vh-280px)]">
        <div class="overflow-y-auto flex-1">
          <table class="w-full text-sm">
            <!-- La balise thead reste fixe en haut grâce à sticky -->
            <thead class="text-left text-xs uppercase tracking-wide text-ink/40 bg-paper sticky top-0 z-10 shadow-[0_1px_0_0_rgba(228,225,216,1)]">
              <tr>
                <th class="px-6 py-3 font-medium">Adhérent</th>
                <th class="px-6 py-3 font-medium">Statut</th>
                <th class="px-6 py-3 font-medium">Droits</th>
                <th class="px-6 py-3 font-medium">Adhésion</th>
                <th class="px-6 py-3"></th>
                <th class="px-6 py-3"></th>
                <th class="px-6 py-3"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-line">
              <?php foreach ($newAdherents as $membre){?>
                  <tr>
                  <td class="px-6 py-3.5"><p class="font-medium"><?=$membre->getFirstName()?></p><p class="text-xs text-ink/40"><?=$membre->getEmail()?></p></td>
                  <td class="px-6 py-3.5"><span class="text-xs font-medium px-2.5 py-1 rounded-full bg-pending/15 text-pending">En attente</span></td>
                  <td class="px-6 py-3.5 text-ink/40"><?=$membre->getRole()?></td>
                  <!-- td class="px-6 py-3.5 text-ink/60"><?/*=$membre->getDate()*/?></td> -->
                  <td class="px-6 py-3.5 text-ink/60"><a href="./images/licence.pdf" target="_blank" class="link-to-adhesion-file">Consulter la demande d'adhésion.</a></td>
                  <td class="px-6 py-3.5 text-right">
                    <form method="post" action="index.php">
                      <input type="hidden" name="id" value="<?=$membre->getId()?>">
                      <input type="hidden" name="action" value="valider">
                      <button type="submit" class="text-xs font-medium text-white bg-felt rounded-md px-3 py-1.5 hover:bg-felt-dark">Valider</button>
                    </form>
                  </td>
                  <td class="px-6 py-3.5 text-right">
                    <form method="post" action="index.php">
                      <input type="hidden" name="id" value="<?=$membre->getId()?>">
                      <input type="hidden" name="action" value="refuser">
                      <button type="submit" class="text-xs font-medium text-white bg-occupied rounded-md px-3 py-1.5 hover:opacity-90">Refuser</button>
                    </form>
                  </td>
                  </tr>
              <?php }?>
              <?php foreach ($adherents as $membre){?>
                  <tr>
                  <td class="px-6 py-3.5"><p class="font-medium"><?=$membre->getFirstName()?></p><p class="text-xs text-ink/40"><?=$membre->getEmail()?></p></td>
                  <td class="px-6 py-3.5"><span class="text-xs font-medium px-2.5 py-1 rounded-full bg-available/15 text-available">Validé</span></td>
                  <td class="px-6 py-3.5 text-ink/40"><?=$membre->getRole()?></td>
                  <!-- <td class="px-6 py-3.5 text-ink/60"><?/*=$membre->getDate()*/?></td> -->
                  <td class="px-6 py-3.5 text-right"></td>
                  <td class="px-6 py-3.5 text-right"></td>
                  </tr>
              <?php }?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>

</div>
</body>
</html>