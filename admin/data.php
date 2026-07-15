<?php
define('SITE_DATA_PATH', __DIR__ . '/../data/site-data.json');

function load_site_data(): array {
    $raw = file_get_contents(SITE_DATA_PATH);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function save_site_data(array $data): void {
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $tmp = SITE_DATA_PATH . '.tmp';
    file_put_contents($tmp, $json, LOCK_EX);
    rename($tmp, SITE_DATA_PATH);
}
