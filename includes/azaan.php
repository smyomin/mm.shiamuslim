<?php
function azaan_today(): ?array
{
    $now = new DateTime('now', new DateTimeZone('Asia/Yangon'));
    $d = $now->format('d-m-Y');
    $cache = sys_get_temp_dir() . '/mm_azaan_' . $d . '.json';

    if (is_file($cache)) {
        $saved = json_decode((string) file_get_contents($cache), true);
        if ($saved) {
            return $saved;
        }
    }

    $ctx = stream_context_create(['http' => ['timeout' => 3]]);
    $t = @file_get_contents("https://api.aladhan.com/v1/timingsByCity/$d?city=Yangon&country=Myanmar&method=7", false, $ctx);
    $h = @file_get_contents("https://api.aladhan.com/v1/gToH/$d", false, $ctx);
    $t = $t ? json_decode($t, true) : null;
    $h = $h ? json_decode($h, true) : null;

    if (!isset($t['data']['timings'])) {
        return null;
    }

    $tm = $t['data']['timings'];
    $hijri = '';
    if (isset($h['data']['hijri'])) {
        $x = $h['data']['hijri'];
        $hijri = $x['day'] . ' ' . $x['month']['en'] . ' ' . $x['year'] . ' AH';
    }

    $out = ['date' => $now->format('l, j F Y'), 'hijri' => $hijri, 'times' => []];
    foreach (['Fajr' => 'Fajr', 'Sunrise' => 'Sunrise', 'Dhuhr' => 'Dhuhr', 'Maghrib' => 'Maghrib', 'Isha' => 'Isha'] as $key => $label) {
        $out['times'][$label] = substr($tm[$key], 0, 5);
    }

    @file_put_contents($cache, json_encode($out));
    return $out;
}