<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();
$cfg = require __DIR__ . '/../config.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html><head>
<title>RM3K Navigation</title>
<link rel="stylesheet" type="text/css" href="assets/style.css">
</head>
<body bgcolor="#336699" text="#FFFFFF" link="#FFFF99" vlink="#FFCC66"
      topmargin="0" leftmargin="0" marginwidth="0" marginheight="0">

<table width="100%" border="0" cellpadding="6" cellspacing="0">
<tr><td bgcolor="#000066">
    <font face="Verdana,Arial" size="-1" color="#FFFFFF"><b>&#9658; MAIN MENU</b></font>
</td></tr>
</table>

<table width="100%" border="0" cellpadding="4" cellspacing="0">
    <tr><td bgcolor="#336699"><font face="Verdana,Arial" size="-1">
        <a href="home.php"     target="main"><b>&middot; Dashboard</b></a></font></td></tr>
    <tr><td bgcolor="#447AAA"><font face="Verdana,Arial" size="-1">
        <a href="guests.php"   target="main"><b>&middot; Guest Database</b></a></font></td></tr>
    <tr><td bgcolor="#336699"><font face="Verdana,Arial" size="-1">
        <a href="stays.php"    target="main"><b>&middot; Stay History</b></a></font></td></tr>
    <tr><td bgcolor="#447AAA"><font face="Verdana,Arial" size="-1">
        <a href="pipeline.php" target="main"><b>&middot; Sales Pipeline</b></a></font></td></tr>
    <tr><td bgcolor="#336699"><font face="Verdana,Arial" size="-1">
        <a href="activity.php" target="main"><b>&middot; Activity Log</b></a></font></td></tr>
    <tr><td bgcolor="#447AAA"><font face="Verdana,Arial" size="-1">
        <a href="reports.php"  target="main"><b>&middot; Reports</b></a></font></td></tr>
</table>

<br>
<table width="100%" border="0" cellpadding="6" cellspacing="0">
<tr><td bgcolor="#000066">
    <font face="Verdana,Arial" size="-1" color="#FFFFFF"><b>&#9658; QUICK STATS</b></font>
</td></tr>
</table>

<?php
require __DIR__ . '/../src/db.php';
$db = rm3k_db();
$g  = (int)$db->query('SELECT COUNT(*) FROM guests')->fetchColumn();
$s  = (int)$db->query('SELECT COUNT(*) FROM stays')->fetchColumn();
$d  = (int)$db->query('SELECT COUNT(*) FROM deals WHERE stage NOT LIKE "CLOSED_%"')->fetchColumn();
$a  = (int)$db->query('SELECT COUNT(*) FROM activity')->fetchColumn();
?>
<table width="100%" border="0" cellpadding="3" cellspacing="0">
    <tr><td><font face="Arial" size="-1" color="#FFFFFF">Guests:</font></td>
        <td align="right"><font face="Arial" size="-1" color="#FFFF99"><b><?= $g ?></b></font></td></tr>
    <tr><td><font face="Arial" size="-1" color="#FFFFFF">Stays:</font></td>
        <td align="right"><font face="Arial" size="-1" color="#FFFF99"><b><?= $s ?></b></font></td></tr>
    <tr><td><font face="Arial" size="-1" color="#FFFFFF">Open Deals:</font></td>
        <td align="right"><font face="Arial" size="-1" color="#FFFF99"><b><?= $d ?></b></font></td></tr>
    <tr><td><font face="Arial" size="-1" color="#FFFFFF">Activities:</font></td>
        <td align="right"><font face="Arial" size="-1" color="#FFFF99"><b><?= $a ?></b></font></td></tr>
</table>

<br><br>
<div align="center">
    <font face="Arial" size="-2" color="#CCCCCC">
        <i>System Status</i><br>
        <?php if (!empty($cfg['fancy_mode'])): ?>
            <blink><font color="#00FF00">&#9679; ONLINE</font></blink>
        <?php else: ?>
            <font color="#00FF00">&#9679; ONLINE</font>
        <?php endif; ?>
    </font>
</div>

</body></html>
