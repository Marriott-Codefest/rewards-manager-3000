<?php
// ============================================================================
//  RewardsManager 3000(tm) -- View Helpers
// ============================================================================

function rm3k_h(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function rm3k_money(float $n): string
{
    $cfg = require __DIR__ . '/../config.php';
    return $cfg['currency'] . number_format($n, 2);
}

function rm3k_tier_color(string $tier): string
{
    return [
        'BLUE'     => '#3366CC',
        'SILVER'   => '#999999',
        'GOLD'     => '#CC9933',
        'PLATINUM' => '#660066',
    ][$tier] ?? '#000000';
}

function rm3k_stage_label(string $stage): string
{
    return [
        'PROSPECT'    => 'Prospect',
        'PROPOSAL'    => 'Proposal Out',
        'NEGOTIATION' => 'In Negotiation',
        'CLOSED_WON'  => 'Closed - WON!',
        'CLOSED_LOST' => 'Closed - Lost',
    ][$stage] ?? $stage;
}

function rm3k_page_header(string $title): void
{
    $cfg = require __DIR__ . '/../config.php';
    $fancy = !empty($cfg['fancy_mode']);
    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD HTML 4.01 Transitional//EN\">\n";
    echo "<html><head>\n";
    echo "<title>RewardsManager 3000 :: " . rm3k_h($title) . "</title>\n";
    echo "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\">\n";
    echo "<meta name=\"GENERATOR\" content=\"RewardsManager 3000\">\n";
    echo "<link rel=\"stylesheet\" type=\"text/css\" href=\"assets/style.css\">\n";
    echo "</head>\n";
    echo "<body bgcolor=\"#C0C0C0\" text=\"#000000\" link=\"#0000EE\" vlink=\"#551A8B\">\n";
    echo "<table width=\"100%\" cellpadding=\"4\" cellspacing=\"0\" border=\"0\" bgcolor=\"#000080\">\n";
    echo "<tr><td><font face=\"Verdana,Arial\" color=\"#FFFF00\" size=\"+1\"><b>"
       . rm3k_h($title) . "</b></font></td>";
    echo "<td align=\"right\"><font face=\"Verdana,Arial\" color=\"#FFFFFF\" size=\"-1\">User: <b>"
       . rm3k_h(rm3k_current_user() ?: 'guest') . "</b></font></td></tr></table>\n";
    if ($fancy) {
        echo "<marquee scrollamount=\"3\" bgcolor=\"#FFFFCC\"><font face=\"Comic Sans MS,Arial\" size=\"-1\" color=\"#990000\">"
           . "&#9733; Tip of the day: Always confirm fax numbers before sending contracts. &#9733; "
           . "Don't forget the Q4 sales contest ends Dec 31! &#9733;"
           . "</font></marquee>\n";
    }
    echo "<br>\n";
}

function rm3k_page_footer(): void
{
    echo "<br><hr noshade size=\"1\">\n";
    echo "<table width=\"100%\" border=\"0\"><tr>";
    echo "<td><font face=\"Arial\" size=\"-2\" color=\"#666666\">"
       . "RewardsManager 3000&#153; v3.0.1 build 1998.10.14 &nbsp;|&nbsp; "
       . "&copy; 1994-1998 Acme Hospitality Systems, Inc."
       . "</font></td>";
    echo "<td align=\"right\"><font face=\"Arial\" size=\"-2\" color=\"#666666\">"
       . "Best viewed at 800&times;600 in Netscape Navigator 4.0+"
       . "</font></td>";
    echo "</tr></table>\n";
    echo "</body></html>\n";
}
