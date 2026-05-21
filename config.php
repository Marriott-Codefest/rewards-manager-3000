<?php
// ============================================================================
//  RewardsManager 3000(tm) -- Configuration File
//  (c) 1998 Acme Hospitality Systems, Inc.  All Rights Reserved.
// ----------------------------------------------------------------------------
//  Edit the values below to suit your installation.  See the README for
//  recommended settings on Pentium-class hardware.
// ============================================================================

return [
    // Path to the SQLite database file.  Will be created on first run.
    'db_path'      => __DIR__ . '/data/rm3k.sqlite',

    // Single admin user.  CHANGE THIS BEFORE GOING LIVE!
    'admin_user'   => 'admin',
    'admin_pass'   => 'marriott',

    // Property identification (printed in the top banner)
    'property'     => 'Acme Grand Hotel & Conference Center',
    'property_id'  => 'AGH-001',

    // Currency symbol (we hear "Euro" is coming, but for now...)
    'currency'     => '$',

    // Enable extra-fancy 90s effects (marquee, blink, midi).  Set to FALSE
    // if your IT department has complained.
    'fancy_mode'   => true,
];
