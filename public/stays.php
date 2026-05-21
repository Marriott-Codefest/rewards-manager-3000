<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();

$db = rm3k_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    if ($a === 'create') {
        $stmt = $db->prepare('INSERT INTO stays
            (guest_id,check_in,check_out,room_no,rate_plan,nightly_rate,folio_total,notes)
            VALUES (?,?,?,?,?,?,?,?)');
        $stmt->execute([
            (int)($_POST['guest_id'] ?? 0),
            trim((string)$_POST['check_in']),
            trim((string)$_POST['check_out']),
            trim((string)$_POST['room_no']),
            trim((string)$_POST['rate_plan']),
            (float)($_POST['nightly_rate'] ?? 0),
            (float)($_POST['folio_total']  ?? 0),
            trim((string)($_POST['notes'] ?? '')),
        ]);
        header('Location: stays.php?msg=created');
        exit;
    }
    if ($a === 'delete') {
        $db->prepare('DELETE FROM stays WHERE id=?')->execute([(int)$_POST['id']]);
        header('Location: stays.php?msg=deleted');
        exit;
    }
}

rm3k_page_header('Stay History');
$msg = $_GET['msg'] ?? '';
if ($msg) {
    echo '<table width="100%" border="1" bordercolor="#006600" cellpadding="6" bgcolor="#DDFFDD">'
       . '<tr><td><font face="Arial" size="-1" color="#006600"><b>OK:</b> '
       . rm3k_h(['created'=>'Stay added.','deleted'=>'Stay deleted.'][$msg] ?? '')
       . '</font></td></tr></table><br>';
}

$rows = $db->query("
    SELECT s.*, g.first_name, g.last_name, g.tier
    FROM stays s
    JOIN guests g ON g.id = s.guest_id
    ORDER BY s.check_in DESC
")->fetchAll();

$guests = $db->query('SELECT id, first_name, last_name, member_no FROM guests ORDER BY last_name, first_name')->fetchAll();
?>

<font face="Verdana,Arial" size="+1" color="#000080"><b>Stay History</b></font>
<br><br>

<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF">
<tr bgcolor="#CCCCFF">
    <th align="left"><font face="Arial" size="-1">Guest</font></th>
    <th align="left"><font face="Arial" size="-1">Tier</font></th>
    <th align="left"><font face="Arial" size="-1">Check-In</font></th>
    <th align="left"><font face="Arial" size="-1">Check-Out</font></th>
    <th align="left"><font face="Arial" size="-1">Room</font></th>
    <th align="left"><font face="Arial" size="-1">Rate Plan</font></th>
    <th align="right"><font face="Arial" size="-1">Rate</font></th>
    <th align="right"><font face="Arial" size="-1">Folio</font></th>
    <th>&nbsp;</th>
</tr>
<?php foreach ($rows as $i => $r):
    $bg = $i % 2 ? '#F0F0F0' : '#FFFFFF'; ?>
    <tr bgcolor="<?= $bg ?>">
        <td><font face="Arial" size="-1">
            <a href="guests.php?action=view&amp;id=<?= (int)$r['guest_id'] ?>">
                <?= rm3k_h($r['first_name'].' '.$r['last_name']) ?>
            </a>
        </font></td>
        <td><font face="Arial" size="-1" color="<?= rm3k_tier_color($r['tier']) ?>"><b><?= rm3k_h($r['tier']) ?></b></font></td>
        <td><font face="Arial" size="-1"><?= rm3k_h($r['check_in']) ?></font></td>
        <td><font face="Arial" size="-1"><?= rm3k_h($r['check_out']) ?></font></td>
        <td><font face="Arial" size="-1"><?= rm3k_h($r['room_no']) ?></font></td>
        <td><font face="Arial" size="-1"><?= rm3k_h($r['rate_plan']) ?></font></td>
        <td align="right"><font face="Arial" size="-1"><?= rm3k_money((float)$r['nightly_rate']) ?></font></td>
        <td align="right"><font face="Arial" size="-1"><b><?= rm3k_money((float)$r['folio_total']) ?></b></font></td>
        <td>
            <form method="POST" action="stays.php" style="display:inline;"
                  onsubmit="return confirm('Delete this stay?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="submit" value="X">
            </form>
        </td>
    </tr>
<?php endforeach; ?>
</table>

<br>
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#000080">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>Record a New Stay</b></font></td></tr>
</table>

<form method="POST" action="stays.php">
<input type="hidden" name="action" value="create">
<table border="1" cellpadding="6" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF" width="100%">
<tr>
    <td bgcolor="#CCCCFF" width="160"><font face="Arial" size="-1"><b>Guest</b></font></td>
    <td>
        <select name="guest_id">
            <?php foreach ($guests as $g): ?>
                <option value="<?= (int)$g['id'] ?>">
                    <?= rm3k_h($g['last_name'].', '.$g['first_name'].' ('.$g['member_no'].')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td>
</tr>
<tr><td bgcolor="#CCCCFF"><font face="Arial" size="-1"><b>Check-In</b></font></td>
    <td><input type="text" name="check_in"  size="12" value="<?= date('Y-m-d') ?>"> <font size="-2" color="#666666">(YYYY-MM-DD)</font></td></tr>
<tr><td bgcolor="#CCCCFF"><font face="Arial" size="-1"><b>Check-Out</b></font></td>
    <td><input type="text" name="check_out" size="12" value="<?= date('Y-m-d', strtotime('+1 day')) ?>"></td></tr>
<tr><td bgcolor="#CCCCFF"><font face="Arial" size="-1"><b>Room #</b></font></td>
    <td><input type="text" name="room_no"   size="8"></td></tr>
<tr><td bgcolor="#CCCCFF"><font face="Arial" size="-1"><b>Rate Plan</b></font></td>
    <td><input type="text" name="rate_plan" size="16" value="LEISURE"></td></tr>
<tr><td bgcolor="#CCCCFF"><font face="Arial" size="-1"><b>Nightly Rate</b></font></td>
    <td><input type="text" name="nightly_rate" size="10" value="0.00"></td></tr>
<tr><td bgcolor="#CCCCFF"><font face="Arial" size="-1"><b>Folio Total</b></font></td>
    <td><input type="text" name="folio_total"  size="10" value="0.00"></td></tr>
<tr><td bgcolor="#CCCCFF" valign="top"><font face="Arial" size="-1"><b>Notes</b></font></td>
    <td><textarea name="notes" rows="3" cols="60"></textarea></td></tr>
</table>
<br>
<input type="submit" value="  Add Stay  ">
</form>

<?php rm3k_page_footer(); ?>
