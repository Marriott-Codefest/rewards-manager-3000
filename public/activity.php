<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();

$db = rm3k_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    if ($a === 'create') {
        $stmt = $db->prepare('INSERT INTO activity
            (occurred_on,kind,guest_id,deal_id,summary,details,owner)
            VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([
            trim((string)$_POST['occurred_on']),
            trim((string)$_POST['kind']),
            $_POST['guest_id'] !== '' ? (int)$_POST['guest_id'] : null,
            $_POST['deal_id']  !== '' ? (int)$_POST['deal_id']  : null,
            trim((string)$_POST['summary']),
            trim((string)$_POST['details']),
            trim((string)$_POST['owner']),
        ]);
        header('Location: activity.php?msg=created');
        exit;
    }
    if ($a === 'delete') {
        $db->prepare('DELETE FROM activity WHERE id=?')->execute([(int)$_POST['id']]);
        header('Location: activity.php?msg=deleted');
        exit;
    }
}

rm3k_page_header('Activity Log');
$msg = $_GET['msg'] ?? '';
if ($msg) {
    echo '<table width="100%" border="1" bordercolor="#660000" cellpadding="6" bgcolor="#FFDDDD">'
       . '<tr><td><font face="Arial" size="-1" color="#660000"><b>OK:</b> '
       . rm3k_h(['created'=>'Activity logged.','deleted'=>'Activity removed.'][$msg] ?? '')
       . '</font></td></tr></table><br>';
}

$rows = $db->query("
    SELECT a.*, g.first_name, g.last_name, d.account_name
    FROM activity a
    LEFT JOIN guests g ON g.id = a.guest_id
    LEFT JOIN deals  d ON d.id = a.deal_id
    ORDER BY a.occurred_on DESC, a.id DESC
")->fetchAll();

$guests = $db->query('SELECT id, first_name, last_name FROM guests ORDER BY last_name, first_name')->fetchAll();
$deals  = $db->query('SELECT id, account_name FROM deals ORDER BY account_name')->fetchAll();
?>

<font face="Verdana,Arial" size="+1" color="#660000"><b>Activity Log</b></font>
<br><br>

<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#660000" bgcolor="#FFFFFF">
<tr bgcolor="#FFDDDD">
    <th align="left"><font face="Arial" size="-1">Date</font></th>
    <th align="left"><font face="Arial" size="-1">Kind</font></th>
    <th align="left"><font face="Arial" size="-1">Related</font></th>
    <th align="left"><font face="Arial" size="-1">Summary</font></th>
    <th align="left"><font face="Arial" size="-1">Owner</font></th>
    <th>&nbsp;</th>
</tr>
<?php foreach ($rows as $i => $r):
    $bg = $i % 2 ? '#F0F0F0' : '#FFFFFF'; ?>
    <tr bgcolor="<?= $bg ?>">
        <td><font face="Arial" size="-1"><?= rm3k_h($r['occurred_on']) ?></font></td>
        <td><font face="Arial" size="-1"><b><?= rm3k_h($r['kind']) ?></b></font></td>
        <td><font face="Arial" size="-1">
            <?php if ($r['first_name']): ?>
                <a href="guests.php?action=view&amp;id=<?= (int)$r['guest_id'] ?>">
                    <?= rm3k_h($r['first_name'].' '.$r['last_name']) ?>
                </a>
            <?php elseif ($r['account_name']): ?>
                <?= rm3k_h($r['account_name']) ?>
            <?php else: ?>
                &mdash;
            <?php endif; ?>
        </font></td>
        <td><font face="Arial" size="-1"><?= rm3k_h($r['summary']) ?>
            <?php if (!empty($r['details'])): ?>
                <br><font size="-2" color="#666666"><i><?= rm3k_h($r['details']) ?></i></font>
            <?php endif; ?>
        </font></td>
        <td><font face="Arial" size="-1"><i><?= rm3k_h($r['owner']) ?></i></font></td>
        <td>
            <form method="POST" action="activity.php" style="display:inline;"
                  onsubmit="return confirm('Delete this entry?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="submit" value="X">
            </form>
        </td>
    </tr>
<?php endforeach; ?>
</table>

<br>
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#660000">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>Log New Activity</b></font></td></tr>
</table>

<form method="POST" action="activity.php">
<input type="hidden" name="action" value="create">
<table border="1" cellpadding="6" cellspacing="0" bordercolor="#660000" bgcolor="#FFFFFF" width="100%">
<tr><td bgcolor="#FFDDDD" width="160"><font face="Arial" size="-1"><b>Date</b></font></td>
    <td><input type="text" name="occurred_on" size="12" value="<?= date('Y-m-d') ?>"></td></tr>
<tr><td bgcolor="#FFDDDD"><font face="Arial" size="-1"><b>Kind</b></font></td>
    <td>
        <select name="kind">
            <option>CALL</option><option>EMAIL</option><option>FAX</option>
            <option>MEETING</option><option>POSTCARD</option><option>NOTE</option>
        </select>
    </td></tr>
<tr><td bgcolor="#FFDDDD"><font face="Arial" size="-1"><b>Related Guest</b></font></td>
    <td>
        <select name="guest_id">
            <option value="">(none)</option>
            <?php foreach ($guests as $g): ?>
                <option value="<?= (int)$g['id'] ?>">
                    <?= rm3k_h($g['last_name'].', '.$g['first_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td></tr>
<tr><td bgcolor="#FFDDDD"><font face="Arial" size="-1"><b>Related Deal</b></font></td>
    <td>
        <select name="deal_id">
            <option value="">(none)</option>
            <?php foreach ($deals as $d): ?>
                <option value="<?= (int)$d['id'] ?>"><?= rm3k_h($d['account_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </td></tr>
<tr><td bgcolor="#FFDDDD"><font face="Arial" size="-1"><b>Summary</b></font></td>
    <td><input type="text" name="summary" size="60"></td></tr>
<tr><td bgcolor="#FFDDDD" valign="top"><font face="Arial" size="-1"><b>Details</b></font></td>
    <td><textarea name="details" rows="3" cols="60"></textarea></td></tr>
<tr><td bgcolor="#FFDDDD"><font face="Arial" size="-1"><b>Owner</b></font></td>
    <td><input type="text" name="owner" size="16" value="<?= rm3k_h(rm3k_current_user()) ?>"></td></tr>
</table>
<br>
<input type="submit" value="  Log Activity  ">
</form>

<?php rm3k_page_footer(); ?>
