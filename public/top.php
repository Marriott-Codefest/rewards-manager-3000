<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/helpers.php';
rm3k_require_login();
$cfg = require __DIR__ . '/../config.php';
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html><head>
<title>RM3K Banner</title>
<link rel="stylesheet" type="text/css" href="assets/style.css">
</head>
<body bgcolor="#000080" text="#FFFFFF" topmargin="0" leftmargin="0" marginwidth="0" marginheight="0">
<table width="100%" height="100%" border="0" cellpadding="6" cellspacing="0">
<tr>
    <td valign="middle">
        <font face="Impact,Arial Black,Arial" color="#FFFF00" size="+3">
            <b>R<font color="#FF6600">e</font>wards<font color="#FF6600">M</font>anager
            <font color="#FFFFFF">3000</font></b>
        </font><font face="Arial" size="-2" color="#FFFFFF">&#153;</font>
        &nbsp;&nbsp;
        <font face="Verdana,Arial" color="#CCCCCC" size="-1">
            <i>The Ultimate Guest Relationship Solution</i>
        </font>
    </td>
    <td align="right" valign="middle">
        <font face="Verdana,Arial" size="-1" color="#FFFFFF">
            <b><?= rm3k_h($cfg['property']) ?></b><br>
            Property ID: <?= rm3k_h($cfg['property_id']) ?> &nbsp;|&nbsp;
            User: <b><?= rm3k_h(rm3k_current_user()) ?></b> &nbsp;|&nbsp;
            <a href="logout.php" target="_top" style="color:#FFFF00;">[ Log Out ]</a>
        </font>
    </td>
</tr>
</table>
</body></html>
