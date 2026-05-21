# RewardsManager 3000™

```
  ____                          _     __  __
 |  _ \ _____      ____ _ _ __ __| |___|  \/  | __ _ _ __   __ _  __ _  ___ _ __
 | |_) / _ \ \ /\ / / _` | '__/ _` / __| |\/| |/ _` | '_ \ / _` |/ _` |/ _ \ '__|
 |  _ <  __/\ V  V / (_| | | | (_| \__ \ |  | | (_| | | | | (_| | (_| |  __/ |
 |_| \_\___| \_/\_/ \__,_|_|  \__,_|___/_|  |_|\__,_|_| |_|\__,_|\__, |\___|_|
                                                                  |___/
                            ============ 3000 ============
```

> **The Ultimate Guest Relationship Solution for the Modern Hotelier**
>
> **★ NEW for 1998! ★** Now with Y2K-ready date routines, full Pentium® II support,
> and a slick frame-based interface that looks great in Netscape Navigator 4.0
> AND Internet Explorer 4.0!

---

## ABOUT THIS SOFTWARE

**RewardsManager 3000™** is a state-of-the-art Customer Relationship Management
system purpose-built for the hospitality industry. Whether you're managing a
roadside Courtyard or a flagship Marriott Marquis, RM3K™ has you covered.

Track your guests. Log their stays. Pamper your top-tier members. Close more
group bookings. All from a single, easy-to-navigate **frameset** interface!

## SYSTEM REQUIREMENTS

| Component   | Minimum                          | Recommended                          |
| ----------- | -------------------------------- | ------------------------------------ |
| CPU         | Intel 486DX2/66                  | Pentium® II 300MHz                   |
| RAM         | 16 MB                            | 64 MB                                |
| Disk        | 40 MB free                       | 1 GB                                 |
| OS          | Windows 95 / NT 4.0 / Linux 2.0  | Windows 98 SE / Solaris 2.6          |
| Browser     | Netscape Navigator 3.0           | Netscape Communicator 4.5            |
| Display     | 640×480, 256 colors              | 800×600, "High Color" (16-bit)       |
| Sound Card  | Optional                         | Sound Blaster 16 (for system dings)  |

## INSTALLATION

This release ships as a single PHP application backed by SQLite, so you can
get it running on any modern machine in about thirty seconds. (We've come a
long way since the Perl/CGI days — see `docs/HISTORY.txt`.)

```sh
# 1. Make sure you have PHP 7.4+ with the pdo_sqlite extension
php -v
php -m | grep pdo_sqlite

# 2. Fire up the built-in dev server from the project root
php -S localhost:8080 -t public

# 3. Point your browser at:
#    http://localhost:8080/
```

The database file (`data/rm3k.sqlite`) and a fresh set of sample guests will
be created automatically on first run.

## DEFAULT LOGIN

```
USERNAME: admin
PASSWORD: marriott
```

(Please change this in `config.php` before you take RewardsManager 3000™ live
on your corporate intranet!)

## FEATURES

  ► **Guest Database** — names, addresses, fax numbers, AOL screen names
  ► **Stay History** — track every visit, room, rate, and folio total
  ► **Loyalty Tiers** — Blue / Silver / Gold / Platinum Elite
  ► **Sales Pipeline** — group bookings, corporate accounts, RFP tracking
  ► **Activity Log** — phone calls, faxes, postcards, follow-ups
  ► **Reports** — top guests, revenue by tier, upcoming birthdays
  ► **Frame-Based UI** — navigation that STAYS PUT while you work
  ► **Y2K Compliant** — 4-digit years throughout. We checked. Twice.

## DIRECTORY LAYOUT

```
rewards-manager-3000/
├── public/             ← document root (point your web server here)
│   ├── index.php       ← frameset entry point
│   ├── top.php         ← top banner frame
│   ├── nav.php         ← left navigation frame
│   ├── home.php        ← welcome / dashboard
│   ├── guests.php      ← guest CRUD
│   ├── stays.php       ← stay history
│   ├── pipeline.php    ← sales pipeline
│   ├── activity.php    ← activity log
│   ├── reports.php     ← reports
│   ├── login.php       ← logon screen
│   ├── logout.php
│   └── assets/
│       ├── style.css   ← tasteful 90s skin
│       └── images/     ← UNDER CONSTRUCTION, NEW!, etc.
├── src/
│   ├── db.php          ← PDO + schema bootstrap
│   ├── auth.php        ← session helpers
│   └── helpers.php     ← formatting, escaping
├── data/               ← SQLite database lives here (auto-created)
├── docs/
│   ├── HISTORY.txt     ← changelog from v1.0 (1994) to v3.0 (1998)
│   └── CHANGELOG.md
├── config.php          ← edit me!
└── README.md           ← you are here
```

## SUPPORT

For technical support, please **fax** your inquiry to 1-800-555-0199, or
email `support@rewardsmanager3k.example.com`. Allow 5–7 business days for
a response. For URGENT issues, our engineers monitor the
`#rewardsmanager` channel on EFnet IRC.

## LEGAL

RewardsManager 3000™ is sample/demo software produced for the
**Marriott Codefest**. Not affiliated with Marriott International, Inc.
All trademarks belong to their respective owners. No warranties expressed
or implied. Use at your own risk. Void where prohibited.

```
  +---------------------------------------+
  |  Best Viewed With Netscape Navigator  |
  |          at 800 x 600 or higher       |
  +---------------------------------------+
```
