<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/data.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
check_csrf();

$data = load_site_data();
$section = $_POST['section'] ?? '';

function t($v){ return trim((string) $v); }

if ($section === 'napi') {
    $names = $_POST['napi_name'] ?? [];
    $prices = $_POST['napi_price'] ?? [];
    $items = [];
    foreach ($names as $i => $name) {
        $name = t($name);
        $price = t($prices[$i] ?? '');
        if ($name === '' && $price === '') continue;
        $items[] = ['name' => $name, 'price' => $price];
    }
    $data['napiMenu'] = [
        'date' => t($_POST['napi_date'] ?? ''),
        'items' => $items,
        'note' => t($_POST['napi_note'] ?? ''),
    ];
    save_site_data($data);
    header('Location: index.php?tab=napi&saved=1');
    exit;
}

if ($section === 'etlap') {
    $catNames = $_POST['cat_name'] ?? [];
    $catIdx = $_POST['cat_idx'] ?? [];
    $etlap = [];
    foreach ($catNames as $pos => $catName) {
        $catName = t($catName);
        if ($catName === '') continue;
        $idx = $catIdx[$pos] ?? null;
        if ($idx === null) continue;
        $itemNames = $_POST['cat_item_name_' . $idx] ?? [];
        $itemNotes = $_POST['cat_item_note_' . $idx] ?? [];
        $itemPrices = $_POST['cat_item_price_' . $idx] ?? [];
        $items = [];
        foreach ($itemNames as $i => $iname) {
            $iname = t($iname);
            $inote = t($itemNotes[$i] ?? '');
            $iprice = t($itemPrices[$i] ?? '');
            if ($iname === '' && $inote === '' && $iprice === '') continue;
            $items[] = ['name' => $iname, 'note' => $inote, 'price' => $iprice];
        }
        $etlap[] = ['category' => $catName, 'items' => $items];
    }
    $data['etlap'] = $etlap;
    save_site_data($data);
    header('Location: index.php?tab=etlap&saved=1');
    exit;
}

if ($section === 'info') {
    $data['opening'] = [
        'weekdays' => t($_POST['opening_weekdays'] ?? ''),
        'delivery' => t($_POST['opening_delivery'] ?? ''),
        'terrace' => t($_POST['opening_terrace'] ?? ''),
    ];
    $data['delivery'] = [
        'minOrder' => t($_POST['delivery_minOrder'] ?? ''),
        'freeDrinkThreshold' => t($_POST['delivery_freeDrinkThreshold'] ?? ''),
        'paymentNote' => t($_POST['delivery_paymentNote'] ?? ''),
        'bigBillNote' => t($_POST['delivery_bigBillNote'] ?? ''),
    ];
    $data['contact'] = [
        'phone1' => t($_POST['contact_phone1'] ?? ''),
        'phone2' => t($_POST['contact_phone2'] ?? ''),
        'phoneNote' => t($_POST['contact_phoneNote'] ?? ''),
        'address' => t($_POST['contact_address'] ?? ''),
    ];
    save_site_data($data);
    header('Location: index.php?tab=info&saved=1');
    exit;
}

header('Location: index.php');
exit;
