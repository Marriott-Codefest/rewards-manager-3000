<?php
// ============================================================================
//  RewardsManager 3000(tm) -- Database Layer
//  Wraps PDO + SQLite and bootstraps the schema on first run.
// ============================================================================

function rm3k_db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $cfg = require __DIR__ . '/../config.php';
    $path = $cfg['db_path'];
    $dir  = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $fresh = !file_exists($path);
    $pdo = new PDO('sqlite:' . $path, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');

    rm3k_db_bootstrap($pdo);
    if ($fresh) {
        rm3k_db_seed($pdo);
    }

    return $pdo;
}

function rm3k_db_bootstrap(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS guests (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            first_name    TEXT NOT NULL,
            last_name     TEXT NOT NULL,
            email         TEXT,
            aol_screen    TEXT,
            phone         TEXT,
            fax           TEXT,
            address       TEXT,
            city          TEXT,
            state         TEXT,
            zip           TEXT,
            country       TEXT DEFAULT 'USA',
            tier          TEXT NOT NULL DEFAULT 'BLUE',
            member_no     TEXT,
            joined_on     TEXT NOT NULL DEFAULT (date('now')),
            notes         TEXT
        );

        CREATE TABLE IF NOT EXISTS stays (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            guest_id      INTEGER NOT NULL REFERENCES guests(id) ON DELETE CASCADE,
            check_in      TEXT NOT NULL,
            check_out     TEXT NOT NULL,
            room_no       TEXT,
            rate_plan     TEXT,
            nightly_rate  REAL NOT NULL DEFAULT 0,
            folio_total   REAL NOT NULL DEFAULT 0,
            notes         TEXT
        );

        CREATE TABLE IF NOT EXISTS deals (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            account_name  TEXT NOT NULL,
            contact_name  TEXT,
            phone         TEXT,
            est_room_nts  INTEGER NOT NULL DEFAULT 0,
            est_revenue   REAL NOT NULL DEFAULT 0,
            stage         TEXT NOT NULL DEFAULT 'PROSPECT',
            close_by      TEXT,
            owner         TEXT,
            notes         TEXT
        );

        CREATE TABLE IF NOT EXISTS activity (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            occurred_on   TEXT NOT NULL DEFAULT (date('now')),
            kind          TEXT NOT NULL,
            guest_id      INTEGER REFERENCES guests(id) ON DELETE SET NULL,
            deal_id       INTEGER REFERENCES deals(id)  ON DELETE SET NULL,
            summary       TEXT NOT NULL,
            details       TEXT,
            owner         TEXT
        );
    ");
}

function rm3k_db_seed(PDO $pdo): void
{
    $guests = [
        ['Bill',    'Lumbergh',   'wlumbergh@initech.example',   'TPSReports98',    '512-555-0101', '512-555-0102', '4120 Freedom Pkwy',     'Austin',      'TX', '78701', 'PLATINUM', 'MR0000001', '1996-03-14', 'Prefers corner office views. Likes coffee.'],
        ['Lisa',    'Simpson',    'lsimpson@springfield.example','SaxoGirl1989',    '939-555-0111', null,           '742 Evergreen Terrace', 'Springfield', 'OR', '97477', 'GOLD',     'MR0000002', '1997-08-02', 'Vegetarian meal preference. Travels with saxophone.'],
        ['Dana',    'Scully',     'dscully@fbi.example',         'TheTruthIsOutTh', '202-555-0177', '202-555-0178', '935 Pennsylvania Ave',  'Washington',  'DC', '20535', 'GOLD',     'MR0000003', '1995-11-09', 'Late check-ins common. Quiet floor preferred.'],
        ['Frasier', 'Crane',      'fcrane@kacl.example',         'GoodNightSeattle','206-555-0144', '206-555-0145', '1901 5th Ave',          'Seattle',     'WA', '98101', 'PLATINUM', 'MR0000004', '1994-09-16', 'Always requests sherry in the room. Brother stays separately.'],
        ['Carrie',  'Bradshaw',   'cbradshaw@star.example',      'ShoeFanatic',     '212-555-0188', null,           '245 E 73rd St',         'New York',    'NY', '10021', 'SILVER',   'MR0000005', '1998-06-06', 'Extra closet space appreciated. Late riser.'],
        ['Hiro',    'Protagonist','hiro@blackSun.example',       'SamuraiCoder',    '415-555-0123', null,           '1 Stephenson Way',      'Oakland',    'CA',  '94607', 'BLUE',     'MR0000006', '1998-01-22', 'High-speed modem line required in room.'],
    ];

    $g = $pdo->prepare('INSERT INTO guests
        (first_name,last_name,email,aol_screen,phone,fax,address,city,state,zip,tier,member_no,joined_on,notes)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach ($guests as $row) {
        $g->execute($row);
    }

    $stays = [
        [1, '1998-01-12', '1998-01-15', '412', 'CORP-AAA', 189.00,  720.50, 'Used business center extensively.'],
        [1, '1998-04-03', '1998-04-04', '518', 'CORP-AAA', 189.00,  205.00, ''],
        [2, '1997-12-20', '1997-12-27', '207', 'LEISURE',  129.00, 1042.75, 'Family holiday booking.'],
        [3, '1998-02-09', '1998-02-11', '1105','GOV-RATE', 159.00,  395.40, 'Requested late checkout.'],
        [4, '1998-05-22', '1998-05-25', 'PH3', 'SUITE',    459.00, 1685.00, 'Comp upgrade applied.'],
        [5, '1998-07-04', '1998-07-07', '622', 'WEEKEND',  219.00,  812.00, ''],
        [6, '1998-09-10', '1998-09-11', '316', 'AAA',      109.00,  133.20, 'First-time guest.'],
    ];
    $s = $pdo->prepare('INSERT INTO stays
        (guest_id,check_in,check_out,room_no,rate_plan,nightly_rate,folio_total,notes)
        VALUES (?,?,?,?,?,?,?,?)');
    foreach ($stays as $row) {
        $s->execute($row);
    }

    $deals = [
        ['Initech Corp.',          'Bill Lumbergh',   '512-555-0101',  120,  22680.00, 'NEGOTIATION', '1998-12-15', 'jsmith', 'Annual TPS conference, mid-Jan.'],
        ['KACL Radio Group',       'Roz Doyle',       '206-555-0140',   45,   8505.00, 'PROPOSAL',    '1998-11-30', 'jsmith', 'Affiliate sales summit.'],
        ['FBI Field Office DC',    'Walter Skinner',  '202-555-0166',   60,   9540.00, 'PROSPECT',    '1999-02-28', 'kchen',  'GOV rate, requires W-9 on file.'],
        ['Black Sun Holdings',     'Y.T.',            '415-555-0124',   30,   3270.00, 'CLOSED_WON',  '1998-09-01', 'kchen',  'Quarterly engineering offsite.'],
    ];
    $d = $pdo->prepare('INSERT INTO deals
        (account_name,contact_name,phone,est_room_nts,est_revenue,stage,close_by,owner,notes)
        VALUES (?,?,?,?,?,?,?,?,?)');
    foreach ($deals as $row) {
        $d->execute($row);
    }

    $acts = [
        ['1998-10-02', 'CALL',     1,    null, 'Confirmed TPS conf room block',    'Bill confirmed 120 rm nts. Wants daily breakfast comp.',     'jsmith'],
        ['1998-10-03', 'FAX',      null, 1,    'Sent contract to Initech',         'Faxed signed BEO and rooming list template.',                  'jsmith'],
        ['1998-10-05', 'EMAIL',    2,    null, 'Sent thank-you note',              'Followed up on holiday family stay; offered Q4 promo code.',   'kchen'],
        ['1998-10-08', 'POSTCARD', 4,    null, 'Mailed Platinum welcome packet',   'Includes lounge access card and parking voucher.',             'sgupta'],
        ['1998-10-10', 'MEETING',  null, 3,    'In-person walkthrough w/ Skinner', 'Toured ballroom and 12th-fl boardroom. Strong interest.',      'kchen'],
        ['1998-10-12', 'CALL',     5,    null, 'Birthday courtesy call',           'Carrie unavailable; left msg with assistant.',                 'sgupta'],
    ];
    $a = $pdo->prepare('INSERT INTO activity
        (occurred_on,kind,guest_id,deal_id,summary,details,owner)
        VALUES (?,?,?,?,?,?,?)');
    foreach ($acts as $row) {
        $a->execute($row);
    }
}
