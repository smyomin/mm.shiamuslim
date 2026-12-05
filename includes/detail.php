<?php
function detail_photo(string $folder, string $file, string $alt): string
{
    if ($file !== '') {
        return '<div class="detail-media"><img src="/uploads/' . $folder . '/' . rawurlencode(basename($file)) . '" alt="' . htmlspecialchars($alt) . '" loading="lazy"></div>';
    }
    return '<div class="detail-media is-empty" aria-hidden="true"><svg viewBox="0 0 40 40" width="72" height="72"><g fill="none" stroke="#e3c25b" stroke-width="1.5"><rect x="9" y="9" width="22" height="22"/><rect x="9" y="9" width="22" height="22" transform="rotate(45 20 20)"/></g></svg></div>';
}

function detail_text(string $title, string $text): string
{
    if ($text === '') {
        return '';
    }
    return '<section class="detail-text"><h2>' . htmlspecialchars($title) . '</h2><p>' . nl2br(htmlspecialchars($text)) . '</p></section>';
}