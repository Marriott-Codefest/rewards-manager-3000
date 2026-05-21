<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();

$db     = rm3k_db();
$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ---------------------------------------------------------------------------
//  POST handling
// ---------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    $fields = ['first_name','last_name','email','aol_screen','phone','fax',
               'address','city','state','zip','tier','member_no','notes'];
    $data = [];
    foreach ($fields as $f) {
        $data[$f] = trim((string)($_POST[$f] ?? ''));
    }

    if ($postAction === 'create') {
        $stmt = $db->prepare("INSERT INTO guests
            (first_name,last_name,email,aol_screen,phone,fax,address,city,state,zip,tier,member_no,notes)
            VALUES (:first_name,:last_name,:email,:aol_screen,:phone,:fax,:address,:city,:state,:zip,:tier,:member_no,:notes)");
        $stmt->execute($data);
        $id = (int)$db->lastInsertId();
        header("Location: guests.php?action=view&id=$id&msg=created");
        exit;
    }
    if ($postAction === 'update' && $id > 0) {
        $data['id'] = $id;
        $stmt = $db->prepare("UPDATE guests SET
            first_name=:first_name,last_name=:last_name,email=:email,
            aol_screen=:aol_screen,phone=:phone,fax=:fax,address=:address,
            city=:city,state=:state,zip=:zip,tier=:tier,member_no=:member_no,
            notes=:notes
            WHERE id=:id");
        $stmt->execute($data);
        header("Location: guests.php?action=view&id=$id&msg=saved");
        exit;
    }
    if ($postAction === 'delete' && $id > 0) {
        $db->prepare('DELETE FROM guests WHERE id=?')->execute([$id]);
        header("Location: guests.php?msg=deleted");
        exit;
    }
}

// ---------------------------------------------------------------------------
//  Render
// ---------------------------------------------------------------------------
rm3k_page_header('Guest Database');

$msg = $_GET['msg'] ?? '';
if ($msg) {
    $labels = [
        'created' => 'New guest record created.',
        'saved'   => 'Guest record saved.',
        'deleted' => 'Guest record deleted.',
    ];
    if (!empty($labels[$msg])) {
        echo '<table width="100%" border="1" bordercolor="#006600" cellpadding="6" bgcolor="#DDFFDD">'
           . '<tr><td><font face="Arial" size="-1" color="#006600"><b>OK:</b> '
           . rm3k_h($labels[$msg]) . '</font></td></tr></table><br>';
    }
}

switch ($action) {
    case 'new':    render_form(null); break;
    case 'edit':   render_form(load_guest($db, $id)); break;
    case 'view':   render_view($db, load_guest($db, $id)); break;
    case 'list':
    default:       render_list($db); break;
}

rm3k_page_footer();

// ---------------------------------------------------------------------------
function load_guest(PDO $db, int $id): ?array {
    if ($id <= 0) return null;
    $s = $db->prepare('SELECT * FROM guests WHERE id=?');
    $s->execute([$id]);
    return $s->fetch() ?: null;
}

function render_list(PDO $db): void {
    $q = trim((string)($_GET['q'] ?? ''));
    if ($q !== '') {
        $s = $db->prepare("SELECT * FROM guests
            WHERE first_name LIKE :q OR last_name LIKE :q OR email LIKE :q
               OR member_no LIKE :q OR city LIKE :q
            ORDER BY last_name, first_name");
        $s->execute([':q' => '%' . $q . '%']);
    } else {
        $s = $db->query('SELECT * FROM guests ORDER BY last_name, first_name');
    }
    $rows = $s->fetchAll();
    ?>
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
    <tr>
        <td><font face="Verdana,Arial" size="+1" color="#000080"><b>Guest Database</b></font></td>
        <td align="right">
            <form method="GET" action="guests.php" style="display:inline;">
                <font face="Arial" size="-1">Search:</font>
                <input type="text" name="q" size="18" value="<?= rm3k_h($q) ?>">
                <input type="submit" value="Find">
                <?php if ($q !== ''): ?>
                    &nbsp;<a href="guests.php"><font face="Arial" size="-1">[clear]</font></a>
                <?php endif; ?>
            </form>
            &nbsp;|&nbsp;
            <a href="guests.php?action=new"><font face="Arial" size="-1"><b>[+ New Guest]</b></font></a>
        </td>
    </tr>
    </table>
    <br>
    <table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF">
    <tr bgcolor="#CCCCFF">
        <th align="left"><font face="Arial" size="-1">Member #</font></th>
        <th align="left"><font face="Arial" size="-1">Name</font></th>
        <th align="left"><font face="Arial" size="-1">Tier</font></th>
        <th align="left"><font face="Arial" size="-1">City / State</font></th>
        <th align="left"><font face="Arial" size="-1">Phone</font></th>
        <th align="left"><font face="Arial" size="-1">Email</font></th>
    </tr>
    <?php foreach ($rows as $i => $r):
        $bg = $i % 2 ? '#F0F0F0' : '#FFFFFF'; ?>
        <tr bgcolor="<?= $bg ?>">
            <td><font face="Arial" size="-1"><?= rm3k_h($r['member_no']) ?></font></td>
            <td><font face="Arial" size="-1">
                <a href="guests.php?action=view&amp;id=<?= (int)$r['id'] ?>">
                    <b><?= rm3k_h($r['last_name'] . ', ' . $r['first_name']) ?></b>
                </a>
            </font></td>
            <td><font face="Arial" size="-1" color="<?= rm3k_tier_color($r['tier']) ?>">
                <b><?= rm3k_h($r['tier']) ?></b></font></td>
            <td><font face="Arial" size="-1"><?= rm3k_h(($r['city'] ?: '') . ($r['state'] ? ', '.$r['state'] : '')) ?></font></td>
            <td><font face="Arial" size="-1"><?= rm3k_h($r['phone']) ?></font></td>
            <td><font face="Arial" size="-1"><?= rm3k_h($r['email']) ?></font></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?>
        <tr><td colspan="6"><font face="Arial" size="-1"><i>No guests found.</i></font></td></tr>
    <?php endif; ?>
    </table>
    <?php
}

function render_view(PDO $db, ?array $g): void {
    if (!$g) { echo '<p><i>Guest not found.</i></p>'; return; }
    $stays = $db->prepare('SELECT * FROM stays WHERE guest_id=? ORDER BY check_in DESC');
    $stays->execute([$g['id']]);
    $stays = $stays->fetchAll();
    ?>
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
    <tr>
        <td><font face="Verdana,Arial" size="+1" color="#000080"><b>
            <?= rm3k_h($g['first_name'].' '.$g['last_name']) ?>
        </b></font>
        &nbsp;<font face="Arial" size="-1" color="<?= rm3k_tier_color($g['tier']) ?>">
            <b>[<?= rm3k_h($g['tier']) ?>]</b></font></td>
        <td align="right">
            <a href="guests.php?action=edit&amp;id=<?= (int)$g['id'] ?>"><font face="Arial" size="-1">[edit]</font></a>
            &nbsp;|&nbsp;
            <form method="POST" action="guests.php?action=delete&amp;id=<?= (int)$g['id'] ?>"
                  style="display:inline;" onsubmit="return confirm('Really delete this guest? This cannot be undone.');">
                <input type="hidden" name="action" value="delete">
                <input type="submit" value="Delete">
            </form>
            &nbsp;|&nbsp;
            <a href="guests.php"><font face="Arial" size="-1">[back to list]</font></a>
        </td>
    </tr>
    </table>
    <br>
    <table width="100%" border="1" cellpadding="6" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF">
    <tr>
        <td width="50%" valign="top">
            <font face="Arial" size="-1">
            <b>Member #:</b> <?= rm3k_h($g['member_no']) ?><br>
            <b>Joined:</b> <?= rm3k_h($g['joined_on']) ?><br>
            <b>Phone:</b> <?= rm3k_h($g['phone']) ?><br>
            <b>Fax:</b> <?= rm3k_h($g['fax']) ?><br>
            <b>Email:</b> <?= rm3k_h($g['email']) ?><br>
            <b>AOL Screen Name:</b> <?= rm3k_h($g['aol_screen']) ?>
            </font>
        </td>
        <td width="50%" valign="top">
            <font face="Arial" size="-1">
            <b>Address:</b><br>
            <?= rm3k_h($g['address']) ?><br>
            <?= rm3k_h(($g['city'] ?: '') . ', ' . ($g['state'] ?: '') . '  ' . ($g['zip'] ?: '')) ?><br>
            <?= rm3k_h($g['country']) ?>
            </font>
        </td>
    </tr>
    <tr><td colspan="2">
        <font face="Arial" size="-1"><b>Notes:</b><br><?= nl2br(rm3k_h($g['notes'])) ?></font>
    </td></tr>
    </table>

    <br>
    <table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#000080">
    <tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>Stay History</b></font></td></tr>
    </table>
    <table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF">
    <tr bgcolor="#CCCCFF">
        <th align="left"><font face="Arial" size="-1">Check-In</font></th>
        <th align="left"><font face="Arial" size="-1">Check-Out</font></th>
        <th align="left"><font face="Arial" size="-1">Room</font></th>
        <th align="left"><font face="Arial" size="-1">Rate Plan</font></th>
        <th align="right"><font face="Arial" size="-1">Rate</font></th>
        <th align="right"><font face="Arial" size="-1">Folio</font></th>
    </tr>
    <?php foreach ($stays as $i => $s):
        $bg = $i % 2 ? '#F0F0F0' : '#FFFFFF'; ?>
        <tr bgcolor="<?= $bg ?>">
            <td><font face="Arial" size="-1"><?= rm3k_h($s['check_in']) ?></font></td>
            <td><font face="Arial" size="-1"><?= rm3k_h($s['check_out']) ?></font></td>
            <td><font face="Arial" size="-1"><?= rm3k_h($s['room_no']) ?></font></td>
            <td><font face="Arial" size="-1"><?= rm3k_h($s['rate_plan']) ?></font></td>
            <td align="right"><font face="Arial" size="-1"><?= rm3k_money((float)$s['nightly_rate']) ?></font></td>
            <td align="right"><font face="Arial" size="-1"><b><?= rm3k_money((float)$s['folio_total']) ?></b></font></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$stays): ?>
        <tr><td colspan="6"><font face="Arial" size="-1"><i>No stays recorded.</i></font></td></tr>
    <?php endif; ?>
    </table>
    <?php
}

function render_form(?array $g): void {
    $isEdit = $g !== null;
    $action = $isEdit ? 'update' : 'create';
    $title  = $isEdit ? 'Edit Guest' : 'New Guest';
    $url    = 'guests.php' . ($isEdit ? '?action=edit&id=' . (int)$g['id'] : '?action=new');
    $tiers  = ['BLUE','SILVER','GOLD','PLATINUM'];
    ?>
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
    <tr>
        <td><font face="Verdana,Arial" size="+1" color="#000080"><b><?= $title ?></b></font></td>
        <td align="right"><a href="guests.php"><font face="Arial" size="-1">[back to list]</font></a></td>
    </tr>
    </table>
    <br>
    <form method="POST" action="<?= $url ?>">
    <input type="hidden" name="action" value="<?= $action ?>">
    <table border="1" cellpadding="6" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF" width="100%">
        <?php
        $f = function(string $label, string $name, string $type='text', int $size=30) use ($g) {
            $val = $g[$name] ?? '';
            echo '<tr><td bgcolor="#CCCCFF" width="180"><font face="Arial" size="-1"><b>'
               . rm3k_h($label) . '</b></font></td><td>';
            if ($type === 'textarea') {
                echo '<textarea name="' . rm3k_h($name) . '" rows="3" cols="60">'
                   . rm3k_h((string)$val) . '</textarea>';
            } else {
                echo '<input type="' . $type . '" name="' . rm3k_h($name)
                   . '" size="' . $size . '" value="' . rm3k_h((string)$val) . '">';
            }
            echo '</td></tr>';
        };
        $f('First Name',  'first_name');
        $f('Last Name',   'last_name');
        $f('Member #',    'member_no', 'text', 16);
        ?>
        <tr><td bgcolor="#CCCCFF"><font face="Arial" size="-1"><b>Tier</b></font></td><td>
            <select name="tier">
                <?php foreach ($tiers as $t): ?>
                    <option value="<?= $t ?>" <?= (($g['tier'] ?? 'BLUE') === $t) ? 'selected' : '' ?>>
                        <?= $t ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td></tr>
        <?php
        $f('Email',           'email');
        $f('AOL Screen Name', 'aol_screen');
        $f('Phone',           'phone', 'text', 20);
        $f('Fax',             'fax',   'text', 20);
        $f('Street Address',  'address');
        $f('City',            'city');
        $f('State',           'state', 'text', 4);
        $f('Zip',             'zip',   'text', 12);
        $f('Notes',           'notes', 'textarea');
        ?>
    </table>
    <br>
    <input type="submit" value="  Save  ">
    <input type="reset"  value="  Reset ">
    <?php if ($isEdit): ?>
        &nbsp;<a href="guests.php?action=view&amp;id=<?= (int)$g['id'] ?>"><font face="Arial" size="-1">[cancel]</font></a>
    <?php endif; ?>
    </form>
    <?php
}
