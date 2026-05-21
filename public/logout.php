<?php
require __DIR__ . '/../src/auth.php';
rm3k_logout();
echo "<html><head><script language=\"JavaScript\">"
   . "if (top != self) { top.location.href = 'login.php'; }"
   . "else { window.location.href = 'login.php'; }"
   . "</script></head><body></body></html>";
