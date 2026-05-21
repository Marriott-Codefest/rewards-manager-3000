<?php
require __DIR__ . '/../src/auth.php';
require __DIR__ . '/../src/helpers.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = (string)($_POST['password'] ?? '');
    if (rm3k_attempt_login($u, $p)) {
        // Bust out of any parent frame and land on the frameset.
        echo "<html><head><script language=\"JavaScript\">"
           . "if (top != self) { top.location.href = 'index.php'; }"
           . "else { window.location.href = 'index.php'; }"
           . "</script></head><body></body></html>";
        exit;
    }
    $err = 'Invalid username or password. Please try again.';
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title>RewardsManager 3000 :: Log On</title>
<link rel="stylesheet" type="text/css" href="assets/style.css">
</head>
<body bgcolor="#000080" text="#FFFFFF">

<table width="100%" height="98%" border="0" cellpadding="0" cellspacing="0">
<tr><td align="center" valign="middle">

<table border="2" cellpadding="0" cellspacing="0" bgcolor="#C0C0C0" bordercolor="#000040" width="460">
<tr><td>

    <!-- title bar -->
    <table width="100%" border="0" cellpadding="6" cellspacing="0" bgcolor="#000080">
    <tr>
        <td><font face="Verdana,Arial" color="#FFFFFF" size="-1"><b>Log On to RewardsManager 3000(tm)</b></font></td>
        <td align="right"><font face="Verdana,Arial" color="#FFFFFF" size="-1"><b>&nbsp;_&nbsp;&#9633;&nbsp;X&nbsp;</b></font></td>
    </tr>
    </table>

    <table width="100%" border="0" cellpadding="10" cellspacing="0">
    <tr><td>

        <font face="Verdana,Arial" size="-1" color="#000000">
            <b>Welcome to RewardsManager 3000(tm)</b><br>
            Please enter your credentials to continue.
        </font>
        <br><br>

        <?php if ($err): ?>
            <table width="100%" border="1" bordercolor="#990000" cellpadding="6" cellspacing="0" bgcolor="#FFEEEE">
            <tr><td><font face="Arial" size="-1" color="#990000"><b>!</b> <?= rm3k_h($err) ?></font></td></tr>
            </table>
            <br>
        <?php endif; ?>

        <form action="login.php" method="POST">
        <table border="0" cellpadding="4" cellspacing="0">
        <tr>
            <td align="right"><font face="Arial" size="-1"><b>Username:</b></font></td>
            <td><input type="text" name="username" size="24" value="admin"></td>
        </tr>
        <tr>
            <td align="right"><font face="Arial" size="-1"><b>Password:</b></font></td>
            <td><input type="password" name="password" size="24"></td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>
                <input type="submit" value="  Log On  ">
                <input type="reset"  value="  Clear   ">
            </td>
        </tr>
        </table>
        </form>

        <br>
        <font face="Arial" size="-2" color="#666666">
            <i>Hint:</i> default credentials are <b>admin</b> / <b>marriott</b>.
            Change them in <code>config.php</code> before production use.
        </font>

    </td></tr>
    </table>

</td></tr>
</table>

<br>
<font face="Arial" size="-2" color="#CCCCCC">
    RewardsManager 3000&#153; &nbsp;&middot;&nbsp; (c) 1994-1998 Acme Hospitality Systems, Inc.
</font>

</td></tr>
</table>

</body>
</html>
