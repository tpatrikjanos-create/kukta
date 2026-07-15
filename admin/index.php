<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/data.php';
require_login();

$data = load_site_data();
$tab = $_GET['tab'] ?? 'napi';
if (!in_array($tab, ['napi', 'etlap', 'info'], true)) {
    $tab = 'napi';
}
$csrf = current_csrf_token();
$flash = $_GET['saved'] ?? '';

function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="hu">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kukta Szaki — admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="admin-header">
  <h1>Kukta Szaki — tartalomkezelő</h1>
  <div>
    <a href="../index.php" target="_blank" style="margin-right:16px;">Weboldal megtekintése ↗</a>
    <a href="logout.php">Kijelentkezés</a>
  </div>
</header>

<div class="wrap">

  <?php if ($flash === '1'): ?>
    <div class="flash ok">Sikeresen mentve.</div>
  <?php endif; ?>

  <nav class="tabs">
    <a href="?tab=napi" class="<?= $tab==='napi'?'active':'' ?>">Napi menü</a>
    <a href="?tab=etlap" class="<?= $tab==='etlap'?'active':'' ?>">Állandó étlap</a>
    <a href="?tab=info" class="<?= $tab==='info'?'active':'' ?>">Nyitvatartás &amp; kapcsolat</a>
  </nav>

  <?php if ($tab === 'napi'): ?>

  <form method="post" action="save.php">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="section" value="napi">

    <div class="card">
      <h2>Napi ajánlat</h2>
      <div class="field">
        <label>Dátum (a krétatáblán megjelenő szöveg)</label>
        <input type="text" name="napi_date" value="<?= e($data['napiMenu']['date'] ?? '') ?>">
      </div>

      <label>Tételek</label>
      <div id="napi-items">
        <?php foreach (($data['napiMenu']['items'] ?? []) as $item): ?>
        <div class="row napi-row">
          <input type="text" name="napi_name[]" placeholder="Étel neve" value="<?= e($item['name'] ?? '') ?>">
          <input type="text" name="napi_price[]" placeholder="Ár" value="<?= e($item['price'] ?? '') ?>">
          <button type="button" class="remove-btn" onclick="this.closest('.row').remove()">✕</button>
        </div>
        <?php endforeach; ?>
      </div>
      <button type="button" class="add-btn" onclick="addNapiRow()">+ Új tétel</button>

      <div class="field" style="margin-top:18px;">
        <label>Megjegyzés (a lista alatt)</label>
        <textarea name="napi_note"><?= e($data['napiMenu']['note'] ?? '') ?></textarea>
      </div>
    </div>

    <div class="save-bar">
      <button type="submit" class="primary">Mentés</button>
    </div>
  </form>

  <template id="napi-row-tpl">
    <div class="row napi-row">
      <input type="text" name="napi_name[]" placeholder="Étel neve">
      <input type="text" name="napi_price[]" placeholder="Ár">
      <button type="button" class="remove-btn" onclick="this.closest('.row').remove()">✕</button>
    </div>
  </template>
  <script>
    function addNapiRow(){
      const tpl = document.getElementById('napi-row-tpl').content.cloneNode(true);
      document.getElementById('napi-items').appendChild(tpl);
    }
  </script>

  <?php elseif ($tab === 'etlap'): ?>

  <form method="post" action="save.php">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="section" value="etlap">

    <div id="etlap-categories">
      <?php foreach (($data['etlap'] ?? []) as $ci => $cat): ?>
      <div class="category-block">
        <input type="hidden" name="cat_idx[]" value="<?= $ci ?>">
        <div class="cat-head">
          <input type="text" name="cat_name[]" placeholder="Kategória neve" value="<?= e($cat['category'] ?? '') ?>">
          <button type="button" class="remove-btn" onclick="this.closest('.category-block').remove()">✕</button>
        </div>
        <div class="cat-items" data-cat="<?= $ci ?>">
          <?php foreach (($cat['items'] ?? []) as $item): ?>
          <div class="row etlap-item-row">
            <input type="text" name="cat_item_name_<?= $ci ?>[]" placeholder="Étel neve" value="<?= e($item['name'] ?? '') ?>">
            <input type="text" name="cat_item_note_<?= $ci ?>[]" placeholder="Megjegyzés (opcionális)" value="<?= e($item['note'] ?? '') ?>">
            <input type="text" name="cat_item_price_<?= $ci ?>[]" placeholder="Ár" value="<?= e($item['price'] ?? '') ?>">
            <button type="button" class="remove-btn" onclick="this.closest('.row').remove()">✕</button>
          </div>
          <?php endforeach; ?>
        </div>
        <button type="button" class="add-btn" onclick="addItemRow(this, <?= $ci ?>)">+ Új tétel</button>
      </div>
      <?php endforeach; ?>
    </div>

    <button type="button" class="add-btn" onclick="addCategory()">+ Új kategória</button>

    <div class="save-bar">
      <button type="submit" class="primary">Mentés</button>
    </div>
  </form>

  <script>
    let newCatCounter = 100000;
    function addCategory(){
      const idx = newCatCounter++;
      const wrap = document.createElement('div');
      wrap.className = 'category-block';
      wrap.innerHTML = `
        <input type="hidden" name="cat_idx[]" value="${idx}">
        <div class="cat-head">
          <input type="text" name="cat_name[]" placeholder="Kategória neve">
          <button type="button" class="remove-btn" onclick="this.closest('.category-block').remove()">✕</button>
        </div>
        <div class="cat-items" data-cat="${idx}"></div>
        <button type="button" class="add-btn" onclick="addItemRow(this, ${idx})">+ Új tétel</button>
      `;
      document.getElementById('etlap-categories').appendChild(wrap);
    }
    function addItemRow(btn, catIdx){
      const container = btn.closest('.category-block').querySelector('.cat-items');
      const row = document.createElement('div');
      row.className = 'row etlap-item-row';
      row.innerHTML = `
        <input type="text" name="cat_item_name_${catIdx}[]" placeholder="Étel neve">
        <input type="text" name="cat_item_note_${catIdx}[]" placeholder="Megjegyzés (opcionális)">
        <input type="text" name="cat_item_price_${catIdx}[]" placeholder="Ár">
        <button type="button" class="remove-btn" onclick="this.closest('.row').remove()">✕</button>
      `;
      container.appendChild(row);
    }
  </script>

  <?php elseif ($tab === 'info'): ?>

  <form method="post" action="save.php">
    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
    <input type="hidden" name="section" value="info">

    <div class="card">
      <h2>Nyitvatartás</h2>
      <div class="field">
        <label>Nyitvatartás (hét)</label>
        <input type="text" name="opening_weekdays" value="<?= e($data['opening']['weekdays'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Kiszállítási időszak</label>
        <input type="text" name="opening_delivery" value="<?= e($data['opening']['delivery'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Terasz</label>
        <input type="text" name="opening_terrace" value="<?= e($data['opening']['terrace'] ?? '') ?>">
      </div>
    </div>

    <div class="card">
      <h2>Kiszállítás</h2>
      <div class="field">
        <label>Minimum rendelés (címke)</label>
        <input type="text" name="delivery_minOrder" value="<?= e($data['delivery']['minOrder'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Ajándék üdítő szöveg</label>
        <input type="text" name="delivery_freeDrinkThreshold" value="<?= e($data['delivery']['freeDrinkThreshold'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Fizetési megjegyzés</label>
        <input type="text" name="delivery_paymentNote" value="<?= e($data['delivery']['paymentNote'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Nagy címletű fizetés megjegyzés</label>
        <input type="text" name="delivery_bigBillNote" value="<?= e($data['delivery']['bigBillNote'] ?? '') ?>">
      </div>
    </div>

    <div class="card">
      <h2>Kapcsolat</h2>
      <div class="field">
        <label>Telefonszám 1</label>
        <input type="text" name="contact_phone1" value="<?= e($data['contact']['phone1'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Telefonszám 2</label>
        <input type="text" name="contact_phone2" value="<?= e($data['contact']['phone2'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Telefon melletti megjegyzés</label>
        <input type="text" name="contact_phoneNote" value="<?= e($data['contact']['phoneNote'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Cím</label>
        <input type="text" name="contact_address" value="<?= e($data['contact']['address'] ?? '') ?>">
      </div>
    </div>

    <div class="save-bar">
      <button type="submit" class="primary">Mentés</button>
    </div>
  </form>

  <?php endif; ?>

</div>
</body>
</html>
