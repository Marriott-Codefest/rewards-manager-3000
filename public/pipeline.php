<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();

$db = rm3k_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    if ($a === 'create') {
        $stmt = $db->prepare('INSERT INTO deals
            (account_name,contact_name,phone,est_room_nts,est_revenue,stage,close_by,owner,notes)
            VALUES (?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            trim((string)$_POST['account_name']),
            trim((string)$_POST['contact_name']),
            trim((string)$_POST['phone']),
            (int)$_POST['est_room_nts'],
            (float)$_POST['est_revenue'],
            trim((string)$_POST['stage']),
            trim((string)$_POST['close_by']),
            trim((string)$_POST['owner']),
            trim((string)($_POST['notes'] ?? '')),
        ]);
        header('Location: pipeline.php?msg=created');
        exit;
    }
    if ($a === 'advance') {
        $id    = (int)$_POST['id'];
        $stage = (string)$_POST['stage'];
        $db->prepare('UPDATE deals SET stage=? WHERE id=?')->execute([$stage, $id]);
        header('Location: pipeline.php?msg=updated');
        exit;
    }
    if ($a === 'delete') {
        $db->prepare('DELETE FROM deals WHERE id=?')->execute([(int)$_POST['id']]);
        header('Location: pipeline.php?msg=deleted');
        exit;
    }
}

rm3k_page_header('Sales Pipeline');
$msg = $_GET['msg'] ?? '';
if ($msg) {
    echo '<table width="100%" border="1" bordercolor="#006600" cellpadding="6" bgcolor="#DDFFDD">'
       . '<tr><td><font face="Arial" size="-1" color="#006600"><b>OK:</b> '
       . rm3k_h([
            'created' => 'Deal added to pipeline.',
            'updated' => 'Deal updated.',
            'deleted' => 'Deal removed.',
         ][$msg] ?? '')
       . '</font></td></tr></table><br>';
}

$rows = $db->query('SELECT * FROM deals ORDER BY
    CASE stage
        WHEN "PROSPECT" THEN 1
        WHEN "PROPOSAL" THEN 2
        WHEN "NEGOTIATION" THEN 3
        WHEN "CLOSED_WON" THEN 4
        WHEN "CLOSED_LOST" THEN 5
        ELSE 9 END,
    close_by ASC')->fetchAll();
?>

<font face="Verdana,Arial" size="+1" color="#006600"><b>Sales Pipeline</b></font>
<br><br>

<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#006600" bgcolor="#FFFFFF">
<tr bgcolor="#CCFFCC">
    <th align="left"><font face="Arial" size="-1">Account</font></th>
    <th align="left"><font face="Arial" size="-1">Contact</font></th>
    <th align="left"><font face="Arial" size="-1">Stage</font></th>
    <th align="right"><font face="Arial" size="-1">Rm Nts</font></th>
    <th align="right"><font face="Arial" size="-1">Est. Rev</font></th>
    <th align="left"><font face="Arial" size="-1">Close By</font></th>
    <th align="left"><font face="Arial" size="-1">Owner</font></th>
    <th>&nbsp;</th>
</tr>
<?php foreach ($rows as $i => $r):
    $bg = $i % 2 ? '#F0F0F0' : '#FFFFFF';
    $stageColor = [
        'PROSPECT'    => '#666666',
        'PROPOSAL'    => '#3366CC',
        'NEGOTIATION' => '#CC9933',
        'CLOSED_WON'  => '#006600',
        'CLOSED_LOST' => '#990000',
    ][$r['stage']] ?? '#000000';
    ?>
    <tr bgcolor="<?= $bg ?>">
        <td><font face="Arial" size="-1"><b><?= rm3k_h($r['account_name']) ?></b></font></td>
        <td><font face="Arial" size="-1"><?= rm3k_h($r['contact_name']) ?><br>
            <font size="-2" color="#666666"><?= rm3k_h($r['phone']) ?></font></font></td>
        <td>
            <form method="POST" action="pipeline.php" style="display:inline;">
                <input type="hidden" name="action" value="advance">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <select name="stage" onchange="this.form.submit()">
                <?php foreach (['PROSPECT','PROPOSAL','NEGOTIATION','CLOSED_WON','CLOSED_LOST'] as $st): ?>
                    <option value="<?= $st ?>" <?= $r['stage']===$st?'selected':'' ?>>
                        <?= rm3k_stage_label($st) ?>
                    </option>
                <?php endforeach; ?>
                </select>
            </form>
            <br><font face="Arial" size="-2" color="<?= $stageColor ?>"><b><?= rm3k_h(rm3k_stage_label($r['stage'])) ?></b></font>
        </td>
        <td align="right"><font face="Arial" size="-1"><?= (int)$r['est_room_nts'] ?></font></td>
        <td align="right"><font face="Arial" size="-1"><b><?= rm3k_money((float)$r['est_revenue']) ?></b></font></td>
        <td><font face="Arial" size="-1"><?= rm3k_h($r['close_by']) ?></font></td>
        <td><font face="Arial" size="-1"><i><?= rm3k_h($r['owner']) ?></i></font></td>
        <td>
            <form method="POST" action="pipeline.php" style="display:inline;"
                  onsubmit="return confirm('Delete this deal?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <input type="submit" value="X">
            </form>
        </td>
    </tr>
    <?php if (!empty($r['notes'])): ?>
        <tr bgcolor="<?= $bg ?>"><td colspan="8">
            <font face="Arial" size="-2" color="#333333">&nbsp;&nbsp;<i><?= rm3k_h($r['notes']) ?></i></font>
        </td></tr>
    <?php endif; ?>
<?php endforeach; ?>
</table>

<br>
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#006600">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>Log a New Deal</b></font></td></tr>
</table>

<form method="POST" action="pipeline.php">
<input type="hidden" name="action" value="create">
<table border="1" cellpadding="6" cellspacing="0" bordercolor="#006600" bgcolor="#FFFFFF" width="100%">
<tr><td bgcolor="#CCFFCC" width="160"><font face="Arial" size="-1"><b>Account Name</b></font></td>
    <td><input type="text" name="account_name" size="40"></td></tr>
<tr><td bgcolor="#CCFFCC"><font face="Arial" size="-1"><b>Primary Contact</b></font></td>
    <td><input type="text" name="contact_name" size="30"></td></tr>
<tr><td bgcolor="#CCFFCC"><font face="Arial" size="-1"><b>Phone</b></font></td>
    <td><input type="text" name="phone" size="20"></td></tr>
<tr><td bgcolor="#CCFFCC"><font face="Arial" size="-1"><b>Est. Room Nights</b></font></td>
    <td><input type="text" name="est_room_nts" size="8" value="0"></td></tr>
<tr><td bgcolor="#CCFFCC"><font face="Arial" size="-1"><b>Est. Revenue</b></font></td>
    <td><input type="text" name="est_revenue"  size="12" value="0.00"></td></tr>
<tr><td bgcolor="#CCFFCC"><font face="Arial" size="-1"><b>Stage</b></font></td>
    <td>
        <select name="stage">
        <?php foreach (['PROSPECT','PROPOSAL','NEGOTIATION','CLOSED_WON','CLOSED_LOST'] as $st): ?>
            <option value="<?= $st ?>"><?= rm3k_stage_label($st) ?></option>
        <?php endforeach; ?>
        </select>
    </td></tr>
<tr><td bgcolor="#CCFFCC"><font face="Arial" size="-1"><b>Close By</b></font></td>
    <td><input type="text" name="close_by" size="12" value="<?= date('Y-m-d', strtotime('+30 days')) ?>"></td></tr>
<tr><td bgcolor="#CCFFCC"><font face="Arial" size="-1"><b>Owner</b></font></td>
    <td><input type="text" name="owner" size="16" value="<?= rm3k_h(rm3k_current_user()) ?>"></td></tr>
<tr><td bgcolor="#CCFFCC" valign="top"><font face="Arial" size="-1"><b>Notes</b></font></td>
    <td><textarea name="notes" rows="3" cols="60"></textarea></td></tr>
</table>
<br>
<input type="submit" value="  Add Deal  ">
</form>

<?php rm3k_page_footer(); ?>
