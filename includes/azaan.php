<?php
function azaan_today(): ?array
{
    $now = new DateTime('now', new DateTimeZone('Asia/Yangon'));
    $d = $now->format('d-m-Y');
    $cache = sys_get_temp_dir() . '/mm_azaan_v2_' . $d . '.json';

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
    $out = [
        'w' => (int) $now->format('w'),
        'd' => (int) $now->format('j'),
        'm' => (int) $now->format('n'),
        'y' => (int) $now->format('Y'),
        'times' => [],
    ];
    if (isset($h['data']['hijri']['month']['number'])) {
        $x = $h['data']['hijri'];
        $out['hd'] = (int) $x['day'];
        $out['hm'] = (int) $x['month']['number'];
        $out['hy'] = (int) $x['year'];
    }
    foreach (['Fajr', 'Sunrise', 'Dhuhr', 'Maghrib', 'Isha'] as $key) {
        $out['times'][$key] = substr($tm[$key], 0, 5);
    }

    @file_put_contents($cache, json_encode($out));
    return $out;
}

function azaan_dates(array $az): string
{
    $s = t('weekday.' . $az['w']) . ', ' . $az['d'] . ' ' . t('month.' . $az['m']) . ' ' . $az['y'];
    if (!empty($az['hm'])) {
        $s .= ' | ' . $az['hd'] . ' ' . t('hijri.' . $az['hm']) . ' ' . $az['hy'] . ' ' . t('hijri.era');
    }
    return $s;
}