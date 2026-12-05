<?php
function directory_card(array $r, string $href, string $module, string $folder): string
{
    [$ico, $color] = module_style($module);
    $e = fn(string $s): string => htmlspecialchars($s);
    $name = loc($r, 'name');
    $place = trim(loc($r, 'township') . ', ' . loc($r, 'city'), ', ');
    $addr = loc($r, 'address');
    $hasPhoto = ($r['photo'] ?? '') !== '';
    $map = strpos($r['map_url'] ?? '', 'https://') === 0 ? $r['map_url'] : '';

    $h = '<article class="dcard" style="--c: ' . $color . '">';
    $h .= '<a class="dc-media' . ($hasPhoto ? '' : ' is-empty') . '" href="' . $e($href) . '" tabindex="-1" aria-hidden="true">';
    $h .= $hasPhoto
        ? '<img src="/uploads/' . $folder . '/' . rawurlencode(basename($r['photo'])) . '" alt="" loading="lazy">'
        : icon($ico, 44);
    $h .= '</a><div class="dc-body">';
    if (!empty($r['type'])) {
        $h .= '<span class="tag">' . $e(t('type.' . $r['type'])) . '</span>';
    }
    $h .= '<h3><a href="' . $e($href) . '">' . $e($name) . '</a></h3>';
    if ($place !== '') {
        $h .= '<p class="dc-place">' . icon('pin', 16) . '<span>' . $e($place) . '</span></p>';
    }
    if ($addr !== '') {
        $h .= '<p class="dc-addr">' . $e($addr) . '</p>';
    }
    $h .= '<div class="dc-actions"><a class="btn-mini fill" href="' . $e($href) . '">' . $e(t('card.details')) . '</a>';
    if ($map !== '') {
        $h .= '<a class="btn-mini" href="' . $e($map) . '" target="_blank" rel="noopener noreferrer">' . $e(t('masjids.directions')) . '</a>';
    }
    $h .= '</div></div></article>';
    return $h;
}