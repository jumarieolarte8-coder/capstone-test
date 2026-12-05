<?php
const SHEET_ID  = '1QXii2z2yGqVPngQOrq3Ejob7617nighEb4uzVeraoqI';
const SHEET_TAB = 'Form Responses 1';
const CACHE_TTL = 60; // seconds

function sheet_fetch_tickets(): array
{
    $cache = sys_get_temp_dir() . '/tickets_sheet_cache.csv';

    if (!is_file($cache) || (time() - filemtime($cache)) > CACHE_TTL) {
        $url = 'https://docs.google.com/spreadsheets/d/' . SHEET_ID
             . '/gviz/tq?tqx=out:csv&sheet=' . rawurlencode(SHEET_TAB);
        $ctx = stream_context_create(['http' => ['timeout' => 5]]);
        $csv = @file_get_contents($url, false, $ctx);
        if ($csv !== false && $csv !== '') {
            file_put_contents($cache, $csv);
        } elseif (!is_file($cache)) {
            return ['error' => 'Could not load the ticket sheet.', 'rows' => []];
        }
        // if fetch failed but a stale cache exists, fall through and use it
    }

    // fgetcsv handles multi-line cells; str_getcsv on split lines does not
    $fh = fopen($cache, 'r');
    $header = fgetcsv($fh);
    $rows = [];
    while (($r = fgetcsv($fh)) !== false) {
        if (count(array_filter($r, fn($c) => trim((string)$c) !== '')) === 0) continue; // skip blank rows
        $rows[] = array_pad($r, 7, '');
    }
    fclose($fh);

    return ['error' => null, 'rows' => array_reverse($rows)]; // newest first
}

function safe_drive_link(string $u): string
{
    return preg_match('#^https://drive\.google\.com/#', $u) ? $u : '';
}