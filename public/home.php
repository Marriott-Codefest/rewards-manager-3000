<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();
rm3k_page_header('Dashboard');

$db = rm3k_db();

$topGuests = $db->query("
    SELECT g.id, g.first_name, g.last_name, g.tier,
           COUNT(s.id) AS visits,
           COALESCE(SUM(s.folio_total),0) AS revenue
    FROM guests g
    LEFT JOIN stays s ON s.guest_id = g.id
    GROUP BY g.id
    ORDER BY revenue DESC, visits DESC
    LIMIT 5
")->fetchAll();

$recent = $db->query("
    SELECT a.*, g.first_name, g.last_name, d.account_name
    FROM activity a
    LEFT JOIN guests g ON g.id = a.guest_id
    LEFT JOIN deals  d ON d.id = a.deal_id
    ORDER BY a.occurred_on DESC, a.id DESC
    LIMIT 6
")->fetchAll();

$pipeline = $db->query("
    SELECT stage, COUNT(*) AS n, COALESCE(SUM(est_revenue),0) AS rev
    FROM deals
    GROUP BY stage
    ORDER BY CASE stage
        WHEN 'PROSPECT' THEN 1
        WHEN 'PROPOSAL' THEN 2
        WHEN 'NEGOTIATION' THEN 3
        WHEN 'CLOSED_WON' THEN 4
        WHEN 'CLOSED_LOST' THEN 5
        ELSE 9 END
")->fetchAll();
?>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
<tr><td>
    <font face="Verdana,Arial" size="+1" color="#000080"><b>Welcome back, <?= rm3k_h(rm3k_current_user()) ?>!</b></font><br>
    <font face="Arial" size="-1" color="#333333">
        Today is <?= date('l, F j, Y') ?>. You have a great day ahead.
    </font>
</td></tr>
</table>

<br>

<!-- ============================== TOP GUESTS ============================== -->
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#000080">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>&#9733; TOP GUESTS BY REVENUE</b></font></td></tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF">
<tr bgcolor="#CCCCFF">
    <th align="left"><font face="Arial" size="-1">Name</font></th>
    <th align="left"><font face="Arial" size="-1">Tier</font></th>
    <th align="right"><font face="Arial" size="-1">Visits</font></th>
    <th align="right"><font face="Arial" size="-1">Revenue</font></th>
</tr>
<?php foreach ($topGuests as $g): ?>
<tr>
    <td><font face="Arial" size="-1">
        <a href="guests.php?action=view&amp;id=<?= (int)$g['id'] ?>"><?= rm3k_h($g['first_name'].' '.$g['last_name']) ?></a>
    </font></td>
    <td><font face="Arial" size="-1" color="<?= rm3k_tier_color($g['tier']) ?>"><b><?= rm3k_h($g['tier']) ?></b></font></td>
    <td align="right"><font face="Arial" size="-1"><?= (int)$g['visits'] ?></font></td>
    <td align="right"><font face="Arial" size="-1"><b><?= rm3k_money((float)$g['revenue']) ?></b></font></td>
</tr>
<?php endforeach; ?>
</table>

<br>

<!-- ============================== PIPELINE SUMMARY ============================== -->
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#006600">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>$ SALES PIPELINE SUMMARY</b></font></td></tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#006600" bgcolor="#FFFFFF">
<tr bgcolor="#CCFFCC">
    <th align="left"><font face="Arial" size="-1">Stage</font></th>
    <th align="right"><font face="Arial" size="-1"># Deals</font></th>
    <th align="right"><font face="Arial" size="-1">Est. Revenue</font></th>
</tr>
<?php foreach ($pipeline as $p): ?>
<tr>
    <td><font face="Arial" size="-1"><?= rm3k_h(rm3k_stage_label($p['stage'])) ?></font></td>
    <td align="right"><font face="Arial" size="-1"><?= (int)$p['n'] ?></font></td>
    <td align="right"><font face="Arial" size="-1"><b><?= rm3k_money((float)$p['rev']) ?></b></font></td>
</tr>
<?php endforeach; ?>
</table>

<br>

<!-- ============================== RECENT ACTIVITY ============================== -->
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#660000">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>&#9993; RECENT ACTIVITY</b></font></td></tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#660000" bgcolor="#FFFFFF">
<tr bgcolor="#FFDDDD">
    <th align="left"><font face="Arial" size="-1">Date</font></th>
    <th align="left"><font face="Arial" size="-1">Kind</font></th>
    <th align="left"><font face="Arial" size="-1">Related</font></th>
    <th align="left"><font face="Arial" size="-1">Summary</font></th>
    <th align="left"><font face="Arial" size="-1">By</font></th>
</tr>
<?php foreach ($recent as $a): ?>
<tr>
    <td><font face="Arial" size="-1"><?= rm3k_h($a['occurred_on']) ?></font></td>
    <td><font face="Arial" size="-1"><b><?= rm3k_h($a['kind']) ?></b></font></td>
    <td><font face="Arial" size="-1">
        <?php if (!empty($a['first_name'])): ?>
            <?= rm3k_h($a['first_name'].' '.$a['last_name']) ?>
        <?php elseif (!empty($a['account_name'])): ?>
            <?= rm3k_h($a['account_name']) ?>
        <?php else: ?>
            &mdash;
        <?php endif; ?>
    </font></td>
    <td><font face="Arial" size="-1"><?= rm3k_h($a['summary']) ?></font></td>
    <td><font face="Arial" size="-1"><i><?= rm3k_h($a['owner'] ?? '') ?></i></font></td>
</tr>
<?php endforeach; ?>
</table>

<?php rm3k_page_footer(); ?>
