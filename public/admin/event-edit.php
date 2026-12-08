<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/admin-layout.php';
$user = require_master();
$pdo = db();
$h = fn($s): string => htmlspecialchars((string) $s);
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$cats = ['prayer' => 'Prayer', 'majlis' => 'Majlis', 'dua' => 'Dua', 'lecture' => 'Lecture', 'youth' => 'Youth', 'other' => 'Other'];
$isDate = function (string $s): ?DateTime {
    $d = DateTime::createFromFormat('Y-m-d', $s);
    return ($d && $d->format('Y-m-d') === $s) ? $d : null;
};

$masjids = $pdo->query('SELECT id, name_en FROM masjids ORDER BY name_en')->fetchAll();
$bargahs = $pdo->query('SELECT id, name_en FROM imam_bargahs ORDER BY name_en')->fetchAll();

$e = ['venue' => '', 'category' => 'majlis', 'title_en' => '', 'title_my' => '', 'speaker_en' => '', 'speaker_my' => '',
      'description_en' => '', 'description_my' => '', 'starts_on' => '', 'start_time' => '', 'end_time' => '',
      'visible_to' => 'everyone', 'is_published' => 1, 'repeat_type' => 'none', 'ends_on' => ''];

if ($id) {
    $st = $pdo->prepare('SELECT * FROM events WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        http_response_code(404);
        exit('Event not found.');
    }
    foreach ($e as $k => $v) {
        if (isset($row[$k])) {
            $e[$k] = $row[$k];
        }
    }
    $e['venue'] = $row['masjid_id'] ? 'm:' . $row['masjid_id'] : 'b:' . $row['bargah_id'];
    $e['start_time'] = substr($row['start_time'], 0, 5);
    $e['end_time'] = $row['end_time'] ? substr($row['end_time'], 0, 5) : '';
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? 'save';
    if (!csrf_ok()) {
        $errors[] = 'Your session expired. Please try again.';
    } elseif ($act === 'delete' && $id) {
        $pdo->prepare('DELETE FROM events WHERE id = ?')->execute([$id]);
        log_action((int) $user['id'], 'event.delete', 'event ' . $id . ': ' . $e['title_en']);
        $_SESSION['flash'] = 'Event deleted.';
        header('Location: /admin/events');
        exit;
    } elseif ($id && ($act === 'skip_add' || $act === 'skip_remove')) {
        $sd = trim((string) ($_POST['skip_date'] ?? ''));
        $d = $isDate($sd);
        if ($e['repeat_type'] !== 'weekly') {
            $errors[] = 'Only weekly events can skip a week.';
        } elseif (!$d) {
            $errors[] = 'Choose a valid date.';
        } elseif ($act === 'skip_remove') {
            $pdo->prepare('DELETE FROM event_skips WHERE event_id = ? AND skip_date = ?')->execute([$id, $sd]);
            log_action((int) $user['id'], 'event.unskip', 'event ' . $id . ': ' . $sd);
            $_SESSION['flash'] = 'The skipped date was removed.';
            header('Location: /admin/event-edit?id=' . $id);
            exit;
        } else {
            $first = new DateTime($e['starts_on']);
            if ($d->format('w') !== $first->format('w')) {
                $errors[] = 'That date is not a ' . $first->format('l') . '.';
            } elseif ($sd < $e['starts_on'] || ($e['ends_on'] !== '' && $sd > $e['ends_on'])) {
                $errors[] = 'That date is outside the dates of this event.';
            } else {
                $pdo->prepare('INSERT IGNORE INTO event_skips (event_id, skip_date) VALUES (?, ?)')->execute([$id, $sd]);
                log_action((int) $user['id'], 'event.skip', 'event ' . $id . ': ' . $sd);
                $_SESSION['flash'] = 'That date will be skipped.';
                header('Location: /admin/event-edit?id=' . $id);
                exit;
            }
        }
    } else {
        foreach (['venue', 'category', 'title_en', 'title_my', 'speaker_en', 'speaker_my', 'description_en', 'description_my', 'starts_on', 'start_time', 'end_time', 'visible_to', 'repeat_type', 'ends_on'] as $k) {
            $e[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $e['is_published'] = isset($_POST['is_published']) ? 1 : 0;

        $mid = $bid = null;
        if (preg_match('/^m:(\d+)$/', $e['venue'], $mm)) {
            $mid = (int) $mm[1];
        } elseif (preg_match('/^b:(\d+)$/', $e['venue'], $mm)) {
            $bid = (int) $mm[1];
        } else {
            $errors[] = 'Choose a venue.';
        }
        if ($mid) {
            $q = $pdo->prepare('SELECT COUNT(*) FROM masjids WHERE id = ?');
            $q->execute([$mid]);
            if (!$q->fetchColumn()) {
                $errors[] = 'That masjid does not exist.';
            }
        }
        if ($bid) {
            $q = $pdo->prepare('SELECT COUNT(*) FROM imam_bargahs WHERE id = ?');
            $q->execute([$bid]);
            if (!$q->fetchColumn()) {
                $errors[] = 'That imam bargah does not exist.';
            }
        }
        if ($e['title_en'] === '') {
            $errors[] = 'Enter the title in English.';
        }
        foreach (['title_en', 'title_my', 'speaker_en', 'speaker_my'] as $k) {
            if (mb_strlen($e[$k]) > 150) {
                $errors[] = 'Keep titles and speaker names under 150 characters.';
                break;
            }
        }
        if (!isset($cats[$e['category']])) {
            $errors[] = 'Choose a type.';
        }
        if (!in_array($e['visible_to'], ['everyone', 'members'], true)) {
            $errors[] = 'Choose who can see this event.';
        }
        if (!in_array($e['repeat_type'], ['none', 'weekly'], true)) {
            $errors[] = 'Choose how often the event repeats.';
        }
        if (!$isDate($e['starts_on'])) {
            $errors[] = 'Enter a valid date.';
        }
        if ($e['repeat_type'] !== 'weekly') {
            $e['ends_on'] = '';
        } elseif ($e['ends_on'] !== '') {
            if (!$isDate($e['ends_on'])) {
                $errors[] = 'Enter a valid "repeat until" date, or leave it empty.';
            } elseif ($isDate($e['starts_on']) && $e['ends_on'] < $e['starts_on']) {
                $errors[] = 'The "repeat until" date cannot be before the first date.';
            }
        }
        $tre = '/^([01]\d|2[0-3]):[0-5]\d$/';
        if (!preg_match($tre, $e['start_time'])) {
            $errors[] = 'Enter a valid start time, like 19:30.';
        }
        if ($e['end_time'] !== '' && !preg_match($tre, $e['end_time'])) {
            $errors[] = 'Enter a valid end time, like 21:00, or leave it empty.';
        }

        if (!$errors) {
            $ends = $e['ends_on'] !== '' ? $e['ends_on'] : null;
            $args = [$mid, $bid, $e['category'], $e['title_en'], $e['title_my'], $e['speaker_en'], $e['speaker_my'],
                     $e['description_en'] !== '' ? $e['description_en'] : null,
                     $e['description_my'] !== '' ? $e['description_my'] : null,
                     $e['starts_on'], $e['start_time'], $e['end_time'] !== '' ? $e['end_time'] : null,
                     $e['visible_to'], $e['is_published'], $e['repeat_type'], $ends];
            if ($id) {
                $pdo->prepare('UPDATE events SET masjid_id=?, bargah_id=?, category=?, title_en=?, title_my=?, speaker_en=?, speaker_my=?, description_en=?, description_my=?, starts_on=?, start_time=?, end_time=?, visible_to=?, is_published=?, repeat_type=?, ends_on=? WHERE id=?')
                    ->execute(array_merge($args, [$id]));
                $pdo->prepare("DELETE FROM event_skips WHERE event_id = ? AND (? = 'none' OR skip_date < ? OR (? IS NOT NULL AND skip_date > ?) OR DAYOFWEEK(skip_date) <> DAYOFWEEK(?))")
                    ->execute([$id, $e['repeat_type'], $e['starts_on'], $ends, $ends, $e['starts_on']]);
                log_action((int) $user['id'], 'event.update', 'event ' . $id . ': ' . $e['title_en']);
            } else {
                $pdo->prepare('INSERT INTO events (masjid_id, bargah_id, category, title_en, title_my, speaker_en, speaker_my, description_en, description_my, starts_on, start_time, end_time, visible_to, is_published, repeat_type, ends_on, created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute(array_merge($args, [(int) $user['id']]));
                log_action((int) $user['id'], 'event.create', 'event ' . $pdo->lastInsertId() . ': ' . $e['title_en']);
            }
            $_SESSION['flash'] = 'Event saved.';
            header('Location: /admin/events');
            exit;
        }
    }
}

$skips = [];
if ($id && $e['repeat_type'] === 'weekly') {
    $q = $pdo->prepare('SELECT skip_date FROM event_skips WHERE event_id = ? ORDER BY skip_date');
    $q->execute([$id]);
    $skips = $q->fetchAll(PDO::FETCH_COLUMN);
}
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

admin_head($id ? 'Edit event' : 'Add event', $user, 'events');
?>
<?php if ($flash !== ''): ?><p class="flash"><?= $h($flash) ?></p><?php endif; ?>
<?php if ($errors): ?>
  <div class="form-error"><?php foreach ($errors as $m): ?><div><?= $h($m) ?></div><?php endforeach; ?></div>
<?php endif; ?>
<form class="form-card" method="post" action="/admin/event-edit<?= $id ? '?id=' . $id : '' ?>">
  <input type="hidden" name="csrf" value="<?= $h(csrf_token()) ?>">
  <div class="fgrid">
    <div>
      <label for="venue">Venue</label>
      <select id="venue" name="venue" required>
        <option value="">Choose a venue</option>
        <optgroup label="Masjids">
          <?php foreach ($masjids as $m): $v = 'm:' . $m['id']; ?>
            <option value="<?= $v ?>"<?= $e['venue'] === $v ? ' selected' : '' ?>><?= $h($m['name_en']) ?></option>
          <?php endforeach; ?>
        </optgroup>
        <optgroup label="Imam Bargahs">
          <?php foreach ($bargahs as $b): $v = 'b:' . $b['id']; ?>
            <option value="<?= $v ?>"<?= $e['venue'] === $v ? ' selected' : '' ?>><?= $h($b['name_en']) ?></option>
          <?php endforeach; ?>
        </optgroup>
      </select>
    </div>
    <div class="fgrid two">
      <div><label for="title_en">Title (English)</label><input id="title_en" name="title_en" type="text" maxlength="150" value="<?= $h($e['title_en']) ?>" required></div>
      <div><label for="title_my">Title (Burmese) <span class="hint">optional</span></label><input id="title_my" name="title_my" type="text" maxlength="150" lang="my" value="<?= $h($e['title_my']) ?>"></div>
    </div>
    <div class="fgrid two">
      <div><label for="speaker_en">Speaker (English) <span class="hint">optional</span></label><input id="speaker_en" name="speaker_en" type="text" maxlength="150" value="<?= $h($e['speaker_en']) ?>"></div>
      <div><label for="speaker_my">Speaker (Burmese) <span class="hint">optional</span></label><input id="speaker_my" name="speaker_my" type="text" maxlength="150" lang="my" value="<?= $h($e['speaker_my']) ?>"></div>
    </div>
    <div class="fgrid two">
      <div>
        <label for="category">Type</label>
        <select id="category" name="category">
          <?php foreach ($cats as $k => $label): ?>
            <option value="<?= $k ?>"<?= $e['category'] === $k ? ' selected' : '' ?>><?= $h($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label for="starts_on">Date <span class="hint">first date, if it repeats</span></label><input id="starts_on" name="starts_on" type="date" value="<?= $h($e['starts_on']) ?>" required></div>
    </div>
    <div class="fgrid two">
      <div><label for="start_time">Start time</label><input id="start_time" name="start_time" type="time" value="<?= $h($e['start_time']) ?>" required></div>
      <div><label for="end_time">End time <span class="hint">optional</span></label><input id="end_time" name="end_time" type="time" value="<?= $h($e['end_time']) ?>"></div>
    </div>
    <div class="fgrid two">
      <div>
        <label for="repeat_type">Repeats</label>
        <select id="repeat_type" name="repeat_type">
          <option value="none"<?= $e['repeat_type'] === 'none' ? ' selected' : '' ?>>Does not repeat</option>
          <option value="weekly"<?= $e['repeat_type'] === 'weekly' ? ' selected' : '' ?>>Every week, on the same day as the date</option>
        </select>
      </div>
      <div><label for="ends_on">Repeat until <span class="hint">optional, empty = no end</span></label><input id="ends_on" name="ends_on" type="date" value="<?= $h($e['ends_on']) ?>"></div>
    </div>
    <div class="fgrid two">
      <div><label for="description_en">Description (English) <span class="hint">optional</span></label><textarea id="description_en" name="description_en"><?= $h($e['description_en']) ?></textarea></div>
      <div><label for="description_my">Description (Burmese) <span class="hint">optional</span></label><textarea id="description_my" name="description_my" lang="my"><?= $h($e['description_my']) ?></textarea></div>
    </div>
    <div class="fgrid two">
      <div>
        <label for="visible_to">Who can see it</label>
        <select id="visible_to" name="visible_to">
          <option value="everyone"<?= $e['visible_to'] === 'everyone' ? ' selected' : '' ?>>Everyone</option>
          <option value="members"<?= $e['visible_to'] === 'members' ? ' selected' : '' ?>>Members only</option>
        </select>
      </div>
      <div>
        <label>Status</label>
        <label class="check"><input type="checkbox" name="is_published" value="1"<?= $e['is_published'] ? ' checked' : '' ?>> Live on the website</label>
      </div>
    </div>
  </div>
  <div class="form-actions">
    <button class="btn-admin" type="submit">Save event</button>
    <a href="/admin/events">Cancel</a>
  </div>
</form>

<?php if ($id && $e['repeat_type'] === 'weekly'): ?>
  <div class="form-card">
    <h2>Skipped weeks</h2>
    <p class="hint">Use this when the programme will not take place on one date, for example a holiday.</p>
    <?php if ($skips): ?>
      <ul class="skip-list">
        <?php foreach ($skips as $sd): ?>
          <li>
            <span><?= $h(date('D j M Y', strtotime($sd))) ?></span>
            <form method="post" action="/admin/event-edit?id=<?= $id ?>">
              <input type="hidden" name="csrf" value="<?= $h(csrf_token()) ?>">
              <input type="hidden" name="action" value="skip_remove">
              <input type="hidden" name="skip_date" value="<?= $h($sd) ?>">
              <button class="btn-small-dark" type="submit">Remove</button>
            </form>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="azaan-note">No skipped weeks.</p>
    <?php endif; ?>
    <form method="post" action="/admin/event-edit?id=<?= $id ?>" class="form-actions">
      <input type="hidden" name="csrf" value="<?= $h(csrf_token()) ?>">
      <input type="hidden" name="action" value="skip_add">
      <input type="date" name="skip_date" required>
      <button class="btn-admin" type="submit">Skip this date</button>
    </form>
  </div>
<?php endif; ?>

<?php if ($id): ?>
  <form method="post" action="/admin/event-edit?id=<?= $id ?>" class="form-actions" onsubmit="return confirm('Delete this event for good?');">
    <input type="hidden" name="csrf" value="<?= $h(csrf_token()) ?>">
    <input type="hidden" name="action" value="delete">
    <button class="btn-danger" type="submit">Delete this event</button>
  </form>
<?php endif; ?>
<?php admin_foot(); ?>