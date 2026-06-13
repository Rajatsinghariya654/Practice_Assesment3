<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Global Core Sanitization Helper Function
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}

// Initialize roster data directly (Exact 12 Champions Original Matrix)
$roster = [
    "ironman" => [
        "id" => "CHAMP_01", "name" => "Iron Man", "type" => "Tech", "power" => 88, "ability_val" => 75, "immunity_val" => 70, "unlocked" => true, "cost" => 0, "img" => "assets/images/ironman.png",
        "abilities" => "Arc Reactor Blast, Nano Shield Flight", "immunity" => "EMP Shield Core",
        "about" => "Stark Nanotech offers ultimate tactical versatility. Investing in this asset grants immediate access to auto-targeting systems and unmatched resource optimization, making it highly cost-effective for high-tier long-range combat operations."
    ],
    "thor" => [
        "id" => "CHAMP_02", "name" => "Thor", "type" => "Mystic", "power" => 95, "ability_val" => 90, "immunity_val" => 85, "unlocked" => true, "cost" => 0, "img" => "assets/images/thor.png",
        "abilities" => "God of Thunder strike, Mjolnir throw", "immunity" => "Reality Defiance Core",
        "about" => "Unmatched raw power and survivability. Thor's unique lightning mechanics allow him to chain damage across multiple enemies, making him an ideal choice for players who want a tanky frontline bruiser."
    ],
    "spiderman" => [
        "id" => "CHAMP_03", "name" => "Spider-Man", "type" => "Science", "power" => 85, "ability_val" => 80, "immunity_val" => 65, "unlocked" => true, "cost" => 0, "img" => "assets/images/spiderman.png",
        "abilities" => "Web Shooter Reflexes, Spider Sense", "immunity" => "Bio-toxin Resistance",
        "about" => "Highly agile and versatile skirmisher offering exceptional evasion capabilities and rapid strike combos during high-stakes structural arena simulations."
    ],
    "hulk" => [
        "id" => "CHAMP_04", "name" => "Hulk", "type" => "Science", "power" => 92, "ability_val" => 85, "immunity_val" => 90, "unlocked" => false, "cost" => 3500, "img" => "assets/images/hulk.png",
        "abilities" => "Gamma Smash, Infinite Anger Rage", "immunity" => "Radiation Absorption",
        "about" => "Unmatched raw power and survivability. Hulk's unique rage mechanics allow him to grow stronger as he takes damage, making him an ideal choice for a tanky frontline bruiser."
    ],
    "captainamerica" => [
        "id" => "CHAMP_05", "name" => "Captain America", "type" => "Science", "power" => 80, "ability_val" => 75, "immunity_val" => 85, "unlocked" => false, "cost" => 2000, "img" => "assets/images/captainamerica.png",
        "abilities" => "Vibranium Shield Throw, Combat Tactics", "immunity" => "Fatigue Suppression",
        "about" => "Versatile frontline combatant. Cap's shield mechanics allow for both offense and defense, making him a solid mid-tier investment."
    ],
    "blackpanther" => [
        "id" => "CHAMP_06", "name" => "Black Panther", "type" => "Tech", "power" => 84, "ability_val" => 78, "immunity_val" => 88, "unlocked" => false, "cost" => 2500, "img" => "assets/images/blackpanther.png",
        "abilities" => "Kinetic Energy Burst, Stealth Claws", "immunity" => "Vibranium Armor Shell",
        "about" => "Highly versatile stealth and strike asset. Black Panther's kinetic energy absorption allows him to convert incoming damage into powerful counterattacks."
    ],
    "groot" => [
        "id" => "CHAMP_07", "name" => "Groot", "type" => "Science", "power" => 75, "ability_val" => 60, "immunity_val" => 80, "unlocked" => false, "cost" => 1600, "img" => "assets/images/groot.png",
        "abilities" => "Branch Expansion Stretch, Regeneration", "immunity" => "Cellular Re-growth",
        "about" => "Excellent crowd-control and support asset. Groot specializes in root mechanics, locking multiple fast enemies in place while shielding allies."
    ],
    "doctorstrange" => [
        "id" => "CHAMP_08", "name" => "Doctor Strange", "type" => "Mystic", "power" => 90, "ability_val" => 95, "immunity_val" => 75, "unlocked" => false, "cost" => 4000, "img" => "assets/images/doctorstrange.png",
        "abilities" => "Crimson Bands Spell, Mirror Dimension", "immunity" => "Temporal Anomaly Block",
        "about" => "Supreme mystic utility asset. Strange allows you to manipulate simulation time-streams and create dimensional shields."
    ],
    "wolverine" => [
        "id" => "CHAMP_09", "name" => "Wolverine", "type" => "Science", "power" => 87, "ability_val" => 70, "immunity_val" => 98, "unlocked" => false, "cost" => 3000, "img" => "assets/images/wolverine.png",
        "abilities" => "Adamantium Claw Slash, Regeneration", "immunity" => "Poison Lethality Block",
        "about" => "Unstoppable close-combat mutant shredder. His adamantium claws deal stacking bleed damage that melts armored enemies."
    ],
    "deadpool" => [
        "id" => "CHAMP_10", "name" => "Deadpool", "type" => "Science", "power" => 89, "ability_val" => 82, "immunity_val" => 96, "unlocked" => false, "cost" => 2800, "img" => "assets/images/deadpool.png",
        "abilities" => "Katanas Akimbo Slice, 4th Wall Breaking Taunt", "immunity" => "Hyper Regenerative Healing Factor",
        "about" => "The ultimate high-utility fun asset. Deadpool possesses a flawless healing factor that out-regenerates toxic damage over time."
    ],
    "venom" => [
        "id" => "CHAMP_11", "name" => "Venom", "type" => "Cosmic", "power" => 91, "ability_val" => 85, "immunity_val" => 78, "unlocked" => false, "cost" => 3200, "img" => "assets/images/venom.png",
        "abilities" => "Symbiote Tendril Spike, Shapeshifting Devour", "immunity" => "Physical Trauma Dampening Core",
        "about" => "Brutal alien symbiote offering hybrid offensive capabilities. Venom thrives on health-leech mechanics, stealing life from enemies."
    ],
    "captainmarvel" => [
        "id" => "CHAMP_12", "name" => "Captain Marvel", "type" => "Cosmic", "power" => 96, "ability_val" => 92, "immunity_val" => 88, "unlocked" => false, "cost" => 4500, "img" => "assets/images/captainmarvel.png",
        "abilities" => "Photon Beam Burst, Binary Mode Overdrive", "immunity" => "Cosmic Energy Absorption Shield",
        "about" => "Top-tier powerhouse asset utilizing Kree energy parameters. Activating Binary Mode grants near-invulnerability and exponential damage scaling."
    ]
];

// Session Global Persistent Tracks Initialization
if (!isset($_SESSION['playerName'])) {
    $_SESSION['playerName'] = "Nick Fury";
}
if (!isset($_SESSION['playerCoins'])) {
    $_SESSION['playerCoins'] = 15000;
}
if (!isset($_SESSION['playerGems'])) {
    $_SESSION['playerGems'] = 350;
}

// Syncing Array Configuration across active Sessions
if (!isset($_SESSION['roster']) || empty($_SESSION['roster'])) {
    $_SESSION['roster'] = $roster;
} else {
    $roster = $_SESSION['roster'];
}
?>