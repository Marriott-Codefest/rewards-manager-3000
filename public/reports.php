<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();
rm3k_page_header('Reports');

$db = rm3k_db();

$byTier = $db->query('
    SELECT g.tier,
           COUNT(DISTINCT g.id) AS members,
           COUNT(s.id) AS stays,
           COALESCE(SUM(s.folio_total),0) AS revenue
    FROM guests g
    LEFT JOIN stays s ON s.guest_id = g.id
    GROUP BY g.tier
    ORDER BY revenue DESC
')->fetchAll();

$byOwner = $db->query('
    SELECT owner, COUNT(*) AS deals,
           COALESCE(SUM(est_revenue),0) AS rev,
           SUM(CASE WHEN stage="CLOSED_WON" THEN est_revenue ELSE 0 END) AS won
    FROM deals
    WHERE owner IS NOT NULL AND owner <> ""
    GROUP BY owner
    ORDER BY won DESC, rev DESC
')->fetchAll();

$busyDays = $db->query('
    SELECT check_in AS d, COUNT(*) AS n
    FROM stays
    GROUP BY check_in
    ORDER BY n DESC, d DESC
    LIMIT 5
')->fetchAll();
?>

<font face="Verdana,Arial" size="+1" color="#000080"><b>Reports</b></font>
<br><br>

<!-- ============================== REVENUE BY TIER ============================== -->
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#000080">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>Revenue by Loyalty Tier</b></font></td></tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#000080" bgcolor="#FFFFFF">
<tr bgcolor="#CCCCFF">
    <th align="left"><font face="Arial" size="-1">Tier</font></th>
    <th align="right"><font face="Arial" size="-1">Members</font></th>
    <th align="right"><font face="Arial" size="-1">Stays</font></th>
    <th align="right"><font face="Arial" size="-1">Revenue</font></th>
    <th align="left"><font face="Arial" size="-1">Share</font></th>
</tr>
<?php
$totalRev = array_sum(array_column($byTier, 'revenue'));
foreach ($byTier as $r):
    $pct = $totalRev > 0 ? ((float)$r['revenue'] / $totalRev) * 100.0 : 0.0;
    $bars = (int)round($pct / 2.5);
?>
<tr>
    <td><font face="Arial" size="-1" color="<?= rm3k_tier_color($r['tier']) ?>"><b><?= rm3k_h($r['tier']) ?></b></font></td>
    <td align="right"><font face="Arial" size="-1"><?= (int)$r['members'] ?></font></td>
    <td align="right"><font face="Arial" size="-1"><?= (int)$r['stays'] ?></font></td>
    <td align="right"><font face="Arial" size="-1"><b><?= rm3k_money((float)$r['revenue']) ?></b></font></td>
    <td><font face="Courier New,Courier" size="-1" color="<?= rm3k_tier_color($r['tier']) ?>">
        <?= str_repeat('|', $bars) ?> <?= number_format($pct, 1) ?>%
    </font></td>
</tr>
<?php endforeach; ?>
</table>

<br>

<!-- ============================== SALES LEADERBOARD ============================== -->
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#006600">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>Sales Leaderboard</b></font></td></tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#006600" bgcolor="#FFFFFF">
<tr bgcolor="#CCFFCC">
    <th align="left"><font face="Arial" size="-1">Owner</font></th>
    <th align="right"><font face="Arial" size="-1">Deals</font></th>
    <th align="right"><font face="Arial" size="-1">Pipeline $</font></th>
    <th align="right"><font face="Arial" size="-1">Won $</font></th>
</tr>
<?php foreach ($byOwner as $r): ?>
<tr>
    <td><font face="Arial" size="-1"><b><?= rm3k_h($r['owner']) ?></b></font></td>
    <td align="right"><font face="Arial" size="-1"><?= (int)$r['deals'] ?></font></td>
    <td align="right"><font face="Arial" size="-1"><?= rm3k_money((float)$r['rev']) ?></font></td>
    <td align="right"><font face="Arial" size="-1" color="#006600"><b><?= rm3k_money((float)$r['won']) ?></b></font></td>
</tr>
<?php endforeach; ?>
</table>

<br>

<!-- ============================== BUSIEST DAYS ============================== -->
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="#660000">
<tr><td><font face="Verdana,Arial" size="-1" color="#FFFFFF">&nbsp;<b>Top 5 Check-In Days</b></font></td></tr>
</table>
<table width="100%" border="1" cellpadding="4" cellspacing="0" bordercolor="#660000" bgcolor="#FFFFFF">
<tr bgcolor="#FFDDDD">
    <th align="left"><font face="Arial" size="-1">Date</font></th>
    <th align="right"><font face="Arial" size="-1"># Check-Ins</font></th>
</tr>
<?php foreach ($busyDays as $r): ?>
<tr>
    <td><font face="Arial" size="-1"><?= rm3k_h($r['d']) ?></font></td>
    <td align="right"><font face="Arial" size="-1"><b><?= (int)$r['n'] ?></b></font></td>
</tr>
<?php endforeach; ?>
</table>

<br>
<font face="Arial" size="-2" color="#666666">
    <i>Tip: print these reports to your dot-matrix printer using <b>File &raquo; Print&hellip;</b>.</i>
</font>

<?php rm3k_page_footer(); ?>
