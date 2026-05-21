<?php
require __DIR__ . '/../src/auth.php';
if (!rm3k_is_logged_in()) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Frameset//EN"
    "http://www.w3.org/TR/html4/frameset.dtd">
<html>
<head>
<title>RewardsManager 3000(tm)</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<frameset rows="72,*" border="1" frameborder="1" framespacing="1">
    <frame name="top"  src="top.php"  scrolling="no"   noresize>
    <frameset cols="180,*" border="1" frameborder="1" framespacing="1">
        <frame name="nav"  src="nav.php"  scrolling="auto" noresize>
        <frame name="main" src="home.php" scrolling="auto">
    </frameset>
    <noframes>
        <body bgcolor="#FFFFFF">
            <p>This application requires a frames-capable browser.
            Please upgrade to Netscape Navigator 3.0 or higher.</p>
        </body>
    </noframes>
</frameset>
</html>
