<?php
require_once __DIR__ . '/db.php';

// Gregorian date (Y-m-d) of a Hijri date, using the Umm al-Qura calendar.
function hijri_to_ymd(int $hy, int $hm, int $hd): ?string
{
    if (!class_exists('IntlCalendar')) {
        return null;
    }
    $cal = IntlCalendar::createInstance('UTC', 'en_US@calendar=islamic-umalqura');
    if (!$cal) {
        return null;
    }
    $cal->clear();
    $cal->set(IntlCalendar::FIELD_YEAR, $hy);
    $cal->set(IntlCalendar::FIELD_MONTH, $hm - 1);
    $cal->set(IntlCalendar::FIELD_DAY_OF_MONTH, $hd);
    return gmdate('Y-m-d', (int) floor($cal->getTime() / 1000));
}

function upcoming_islamic_dates(array $az, int $limit = 6): array
{
    try {
        if (empty($az['hm'])) {
            return [];
        }
        $utc = new DateTimeZone('UTC');
        $todayStr = (new DateTime('now', new DateTimeZone('Asia/Yangon')))->format('Y-m-d');
        $today = new DateTimeImmutable($todayStr, $utc);

        // Line our calculation up with the Hijri date shown for today.
        $base = hijri_to_ymd((int) $az['hy'], (int) $az['hm'], (int) $az['hd']);
        if ($base === null) {
            return [];
        }
        $offset = (int) (new DateTimeImmutable($base, $utc))->diff($today)->format('%r%a');
        $shift = ($offset >= 0 ? '+' : '') . $offset . ' days';

        $dateFor = function (int $y, array $r) use ($utc, $shift): ?DateTimeImmutable {
            $ymd = hijri_to_ymd($y, (int) $r['hijri_month'], (int) $r['hijri_day']);
            return $ymd === null ? null : (new DateTimeImmutable($ymd, $utc))->modify($shift);
        };

        $out = [];
        foreach (db()->query('SELECT * FROM islamic_dates WHERE is_active = 1')->fetchAll() as $r) {
            $y = (int) $az['hy'];
            if ($r['hijri_month'] < $az['hm'] || ($r['hijri_month'] == $az['hm'] && $r['hijri_day'] < $az['hd'])) {
                $y++;
            }
            $date = $dateFor($y, $r);
            if ($date !== null && $date < $today) {
                $date = $dateFor($y + 1, $r);
            }
            if ($date === null) {
                continue;
            }
            $out[] = ['row' => $r, 'date' => $date, 'days' => (int) $today->diff($date)->format('%r%a')];
        }
        usort($out, fn($a, $b) => $a['date'] <=> $b['date']);
        return array_slice($out, 0, $limit);
    } catch (Throwable $e) {
        return [];
    }
}

function upcoming_panel(array $items): string
{
    $e = fn($s): string => htmlspecialchars((string) $s);
    $h = '<div class="panel"><h2 class="h-ico">' . icon('calendar', 18) . '<span>' . $e(t('upcoming.title')) . '</span></h2>';
    if (!$items) {
        return $h . '<p class="azaan-note">' . $e(t('upcoming.none')) . '</p></div>';
    }
    $h .= '<ul class="ev-list">';
    foreach ($items as $it) {
        $r = $it['row'];
        $d = $it['date'];
        $when = $it['days'] === 0 ? t('days.today') : ($it['days'] === 1 ? t('days.tomorrow') : sprintf(t('days.in'), $it['days']));
        $h .= '<li class="ev-item"><span class="ev-date ' . $e($r['kind']) . '"><b>' . $d->format('j') . '</b><small>' . $e(t((($GLOBALS['lang'] ?? 'en') === 'my' ? 'month.' : 'month.s.') . (int) $d->format('n'))) . '</small></span>'
            . '<div><strong>' . $e(loc($r, 'title')) . '</strong>'
            . '<div class="ev-sub">' . (int) $r['hijri_day'] . ' ' . $e(t('hijri.' . (int) $r['hijri_month'])) . '</div>'
            . '<div class="ev-when">' . $e($when) . '</div></div></li>';
    }
    return $h . '</ul><p class="azaan-method">' . $e(t('upcoming.note')) . '</p></div>';
}