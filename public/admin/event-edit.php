<?php
require __DIR__ . '/../../includes/auth.php';
require __DIR__ . '/../../includes/admin-layout.php';
$user = require_master();
$pdo = db();
$h = fn($s): string => htmlspecialchars((string) $s);
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$cats = ['prayer' => 'Prayer', 'majlis' => 'Majlis', 'dua' => 'Dua', 'lecture' => 'Lecture', 'youth' => 'Youth', 'other' => 'Other'];

$masjids = $pdo->query('SELECT id, name_en FROM masjids ORDER BY name_en')->fetchAll();
$bargahs = $pdo->query('SELECT id, name_en FROM imam_bargahs ORDER BY name_en')->fetchAll();

$e = ['venue' => '', 'category' => 'majlis', 'title_en' => '', 'title_my' => '', 'speaker_en' => '', 'speaker_my' => '',
      'description_en' => '', 'description_my' => '', 'starts_on' => '', 'start_time' => '', 'end_time' => '',
      'visible_to' => 'everyone', 'is_published' => 1];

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
    if (!csrf_ok()) {
        $errors[] = 'Your session expired. Please try again.';
    } elseif (($_POST['action'] ?? '') === 'delete' && $id) {
        $pdo->prepare('DELETE FROM events WHERE id = ?')->execute([$id]);
        log_action((int) $user['id'], 'event.delete', 'event ' . $id . ': ' . $e['title_en']);
        $_SESSION['flash'] = 'Event deleted.';
        header('Location: /admin/events');
        exit;
    } else {
        foreach (['venue', 'category', 'title_en', 'title_my', 'speaker_en', 'speaker_my', 'description_en', 'description_my', 'starts_on', 'start_time', 'end_time', 'visible_to'] as $k) {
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
        $d = DateTime::createFromFormat('Y-m-d', $e['starts_on']);
        if (!$d || $d->format('Y-m-d') !== $e['starts_on']) {
            $errors[] = 'Enter a valid date.';
        }
        $tre = '/^([01]\d|2[0-3]):[0-5]\d$/';
        if (!preg_match($tre, $e['start_time'])) {
            $errors[] = 'Enter a valid start time, like 19:30.';
        }
        if ($e['end_time'] !== '' && !preg_match($tre, $e['end_time'])) {
            $errors[] = 'Enter a valid end time, like 21:00, or leave it empty.';
        }

        if (!$errors) {
            $args = [$mid, $bid, $e['category'], $e['title_en'], $e['title_my'], $e['speaker_en'], $e['speaker_my'],
                     $e['description_en'] !== '' ? $e['description_en'] : null,
                     $e['description_my'] !== '' ? $e['description_my'] : null,
                     $e['starts_on'], $e['start_time'], $e['end_time'] !== '' ? $e['end_time'] : null,
                     $e['visible_to'], $e['is_published']];
            if ($id) {
                $pdo->prepare('UPDATE events SET masjid_id=?, bargah_id=?, category=?, title_en=?, title_my=?, speaker_en=?, speaker_my=?, description_en=?, description_my=?, starts_on=?, start_time=?, end_time=?, visible_to=?, is_published=? WHERE id=?')
                    ->execute(array_merge($args, [$id]));
                log_action((int) $user['id'], 'event.update', 'event ' . $id . ': ' . $e['title_en']);
            } else {
                $pdo->prepare('INSERT INTO events (masjid_id, bargah_id, category, title_en, title_my, speaker_en, speaker_my, description_en, description_my, starts_on, start_time, end_time, visible_to, is_published, created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute(array_merge($args, [(int) $user['id']]));
                log_action((int) $user['id'], 'event.create', 'event ' . $pdo->lastInsertId() . ': ' . $e['title_en']);
            }
            $_SESSION['flash'] = 'Event saved.';
            header('Location: /admin/events');
            exit;
        }
    }
}

admin_head($id ? 'Edit event' : 'Add event', $user, 'events');
?>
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
      <div><label for="starts_on">Date</label><input id="starts_on" name="starts_on" type="date" value="<?= $h($e['starts_on']) ?>" required></div>
    </div>
    <div class="fgrid two">
      <div><label for="start_time">Start time</label><input id="start_time" name="start_time" type="time" value="<?= $h($e['start_time']) ?>" required></div>
      <div><label for="end_time">End time <span class="hint">optional</span></label><input id="end_time" name="end_time" type="time" value="<?= $h($e['end_time']) ?>"></div>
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
<?php if ($id): ?>
  <form method="post" action="/admin/event-edit?id=<?= $id ?>" class="form-actions" onsubmit="return confirm('Delete this event for good?');">
    <input type="hidden" name="csrf" value="<?= $h(csrf_token()) ?>">
    <input type="hidden" name="action" value="delete">
    <button class="btn-danger" type="submit">Delete this event</button>
  </form>
<?php endif; ?>
<?php admin_foot(); ?>