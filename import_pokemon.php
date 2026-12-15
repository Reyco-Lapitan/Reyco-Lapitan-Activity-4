<?php
require 'config.php';
require_admin();
$title = 'Import Pokémon';
$have = (int)$pdo->query('SELECT COUNT(*) FROM pokemon')->fetchColumn();
include 'header.php';
page_hero('Import Pokémon', 'Kumukuha ng totoong data (name, type, stats, image) mula sa PokeAPI.');
?>
<main class="container mt-4" style="max-width:720px">
  <div class="card card-accent p-3 p-md-4">
    <p class="mb-2">Ngayon: <strong><?= number_format($have) ?></strong> Pokémon sa database mo.</p>
    <p class="text-muted small">Kailangan ng internet. Ang browser mo ang kumukuha ng data sa <code>pokeapi.co</code> at ipinapadala sa server nang paunti-unti. Mga 1–3 minuto para sa lahat. Huwag isara ang tab.</p>
    <div class="form-check mb-4">
      <input class="form-check-input" type="checkbox" id="overwrite">
      <label class="form-check-label" for="overwrite">I-overwrite ang existing na may parehong Dex # <span class="text-muted">(kung hindi naka-check, lalaktawan sila)</span></label>
    </div>
    <button class="btn btn-poke" id="go">Start import</button>

    <div id="box" class="mt-4 d-none">
      <div class="progress mb-2" style="height:14px" role="progressbar"><div id="bar" class="progress-bar" style="width:0%;background:var(--red)"></div></div>
      <div id="status" class="small">Naghahanda…</div>
    </div>
  </div>
  <div class="d-flex gap-2 justify-content-end mt-3">
    <a href="admin.php" class="btn btn-ink">Back to admin</a>
    <a href="export_sql.php" class="btn btn-ink">Download SQL</a>
  </div>
</main>
<?php
$csrf = json_encode(csrf_token());
$extraJs = <<<JS
<script>
const CSRF = $csrf, API = 'https://pokeapi.co/api/v2/';
const sleep = ms => new Promise(r => setTimeout(r, ms));
const cap = s => s.charAt(0).toUpperCase() + s.slice(1);
const KEEP = {'nidoran-f':'Nidoran ♀','nidoran-m':'Nidoran ♂','mr-mime':'Mr. Mime','mime-jr':'Mime Jr.','mr-rime':'Mr. Rime',
  'type-null':'Type: Null','farfetchd':"Farfetch'd",'sirfetchd':"Sirfetch'd",'flabebe':'Flabébé','ho-oh':'Ho-Oh','porygon-z':'Porygon-Z',
  'jangmo-o':'Jangmo-o','hakamo-o':'Hakamo-o','kommo-o':'Kommo-o','wo-chien':'Wo-Chien','chien-pao':'Chien-Pao','ting-lu':'Ting-Lu','chi-yu':'Chi-Yu'};
const pretty = n => KEEP[n] || n.split('-').map(cap).join(' ');

async function getJSON(url) {
  for (let i = 0; i < 4; i++) {
    try { const r = await fetch(url); if (r.ok) return await r.json(); } catch (e) {}
    await sleep(600 * (i + 1));
  }
  throw new Error('Hindi makuha: ' + url);
}
function toRow(p) {
  const stat = n => p.stats.find(s => s.stat.name === n).base_stat;
  const types = p.types.slice().sort((a, b) => a.slot - b.slot).map(t => cap(t.type.name));
  const abil = p.abilities.map(a => a.ability.name.replace(/-/g, ' ')).join(', ');
  const art = (p.sprites.other && p.sprites.other['official-artwork'] && p.sprites.other['official-artwork'].front_default) || p.sprites.front_default || '';
  return { dex_no: p.id, name: pretty(p.name), type: types[0], hp: stat('hp'), attack: stat('attack'), defense: stat('defense'), image_url: art,
    description: types.join(' / ') + ' · ' + (p.height / 10) + ' m · ' + (p.weight / 10) + ' kg · Abilities: ' + abil };
}
document.getElementById('go').addEventListener('click', async function () {
  const btn = this, bar = document.getElementById('bar'), st = document.getElementById('status');
  btn.disabled = true; document.getElementById('box').classList.remove('d-none');
  const tot = {added: 0, updated: 0, skipped: 0};
  try {
    const count = (await getJSON(API + 'pokemon-species?limit=1')).count;
    const STEP = 40;
    for (let start = 1; start <= count; start += STEP) {
      const ids = []; for (let i = start; i < Math.min(start + STEP, count + 1); i++) ids.push(i);
      const rows = (await Promise.all(ids.map(id => getJSON(API + 'pokemon/' + id)))).map(toRow);
      const res = await fetch('import_save.php', { method: 'POST', headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ csrf: CSRF, overwrite: document.getElementById('overwrite').checked, rows }) });
      const out = await res.json();
      if (!res.ok) throw new Error(out.error || 'Server error');
      tot.added += out.added; tot.updated += out.updated; tot.skipped += out.skipped;
      const done = Math.min(start + STEP - 1, count);
      bar.style.width = Math.round(done / count * 100) + '%';
      st.textContent = done + ' / ' + count + ' · added ' + tot.added + ' · updated ' + tot.updated + ' · skipped ' + tot.skipped;
    }
    st.innerHTML = '<strong>Tapos na!</strong> Added ' + tot.added + ', updated ' + tot.updated + ', skipped ' + tot.skipped + '. <a href="admin.php">Tingnan sa admin</a>';
  } catch (err) {
    st.innerHTML = '<span class="text-danger">May error: ' + err.message + '</span> — pwede mong i-click ulit ang Start; lalaktawan ang mga naka-save na.';
    btn.disabled = false;
  }
});
</script>
JS;
include 'footer.php';
