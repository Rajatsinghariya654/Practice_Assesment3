# Marvel Arena Pro - Hero Management & Battle Simulation Platform

A responsive web-based superhero roster management system with battle simulations, hero upgrades, and tactical dossier tracking.

## Project Overview

**Marvel Arena Pro Blueprint** is an interactive hero management dashboard built with PHP, Bootstrap, and vanilla JavaScript. Players manage a roster of Marvel superheroes, unlock new heroes with in-game currency (Credits), upgrade heroes using Cores, and simulate combat scenarios in the Danger Room.

### Core Features

- **🏠 Arena Dashboard** - Grid-based hero card display with quick unlock mechanics
- **📊 Tactical Dossier** - Detailed hero profiles with power metrics, abilities, and immunities
- **⚒️ Recruit Center** - Custom hero creation and locked hero recruitment
- **⚡ Danger Room** - Combat simulation engine with hero performance scoring
- **💎 Upgrade Module** - Core-based stat enhancement system

## Screenshots

### 🏠 Arena Dashboard — Hero Grid
![Arena Dashboard](assets/images/Screenshot%202026-06-13%20120304.png)

### 💎 Core Upgrade Module
![Core Upgrade Module](assets/images/Screenshot%202026-06-13%20120320.png)

### 📊 Tactical Dossier — Hero Profile
![Tactical Dossier](assets/images/Screenshot%202026-06-13%20120334.png)

### ⚡ Danger Room — Battle Simulator
![Danger Room](assets/images/Screenshot%202026-06-13%20120350.png)

### ⚒️ Recruit Center — New Champion Form
![Recruit Center](assets/images/Screenshot%202026-06-13%20120405.png)

---

## Project Structure

```
.
├── public/
│   └── index.php              # Main arena dashboard & hero grid
├── pages/
│   ├── dossier.php            # Individual hero tactical profile
│   ├── recruit.php            # Hero recruitment & custom creation center
│   └── danger_room.php        # Battle simulation arena
├── includes/
│   ├── data.php               # Roster data initialization & session setup
│   ├── header.php             # Navigation header & player HUD
│   ├── footer.php             # Footer & script loading
│   └── modals.php             # Upgrade modal & UI components
├── assets/
│   ├── css/
│   │   └── style.css          # Bootstrap + custom theme styles
│   ├── js/
│   │   ├── script.js          # AJAX handlers & interactivity
│   │   └── validation.js      # Form validation
│   └── images/                # Hero artwork & branding
└── README.md                  # This file
```

## Installation & Setup

### Requirements

- **PHP 7.4+** (PHP 8.0+ recommended)
- **Apache/Nginx** web server
- **Session support** enabled in PHP
- **Bootstrap 5.3+** (CDN-loaded)
- **Bootstrap Icons** (CDN-loaded)
- **Google Fonts** (Plus Jakarta Sans, Space Grotesk)

## Usage Guide

### Main Dashboard (Arena)

- **View Heroes**: Scroll through hero cards showing power %, ability %, and immunity %
- **Unlock Heroes**: Click "UNLOCK ASSET" button to purchase heroes with Credits
- **View Dossier**: Click "STATS" on unlocked hero cards to view detailed profile
- **Upgrade Heroes**: Use "UPGRADE YOUR HEROES" button to inject cores and boost stats



### Tactical Dossier

- Displays comprehensive hero metrics and abilities
- Shows immunity properties and tactical intelligence
- "Return to Champions Grid" link to go back

### Recruit Center

- Create **custom heroes** with custom power levels and abilities
- View locked heroes available for recruitment
- Budget tracking and recruitment statistics

### Danger Room

- Select unlocked heroes and run combat simulations
- View battle log showing performance metrics
- Score calculation based on power, abilities, and immunity stats

## Key Game Mechanics

### Currency System

- **Credits (💰)**: Used to unlock heroes; starting balance = 15,000
- **Cores (💎)**: Used to upgrade hero stats; starting balance = 350
  - Power upgrade: +2% per core
  - Ability upgrade: +5% per core
  - Immunity upgrade: +4% per core

### Hero Properties

Each hero has three main stats (0-100%):
1. **Power Efficiency**: Overall combat potency
2. **Ability Capacity**: Special move effectiveness
3. **Immunity Core**: Defensive capability

### Session Persistence

All hero state (unlocks, upgrades, custom heroes) persists in `$_SESSION` during the session. 
To reset, clear session cookies or restart the server.

## Backend Architecture

### AJAX Endpoints

All interactive features use asynchronous AJAX POST requests:

#### 1. Buy/Unlock Hero

```php
POST public/index.php
Body: ajax_buy_hero_key=herokey

Response (JSON):
{
  "success": true/false,
  "msg": "Status message",
  "new_credits": 12500
}
```

#### 2. Upgrade Hero with Cores

```php
POST public/index.php
Body: ajax_upgrade_hero_id=CHAMP_01&ajax_upgrade_type=power

Response (JSON):
{
  "success": true/false,
  "msg": "Upgrade details",
  "new_gems": 349
}
```

## Frontend Technologies

- **HTML5 / CSS3**: Semantic markup & responsive design
- **Bootstrap 5.3**: Grid system, components, utilities
- **Vanilla JavaScript**: AJAX calls, event handling
- **Fetch API**: Asynchronous backend communication

## Styling & Theming

### CSS Architecture

- **Root Variables**: `--bg-light-pure`, `--color-accent-blue`, `--color-accent-purple`, `--color-accent-orange`
- **Light Theme**: Fixed light mode styling with CSS3 variables
- **Responsive Breakpoints**: Mobile-first Bootstrap design
- **Premium Cards**: `.premium-minimal-card` with shadow & hover effects

### Custom Classes

- `.hero-class-badge`: Hero type badges (Tech, Mystic, Science, Cosmic)
- `.btn-upgrade-action`: Primary action buttons
- `.terminal-feed`: Terminal-style logging area
- `.font-space`: "Space Grotesk" font for headers
- `.font-jakarta`: "Plus Jakarta Sans" font for body

## Browser Compatibility

- ✅ Chrome/Chromium 90+
- ✅ Firefox 88+
- ✅ Safari 14+
- ✅ Edge 90+
- ⚠️ IE11: Not supported (requires transpilation)

## Development Notes

### Common Issues & Solutions

**Issue**: Images not loading
- **Solution**: Ensure image paths include `/internship2026/Practice_Assignment3_UpdatedMarvel/` prefix or use relative paths from document root

**Issue**: Session data lost on page reload
- **Solution**: Ensure PHP session handler is configured correctly. Check `php.ini` for `session.save_path`

**Issue**: AJAX requests return 404
- **Solution**: Verify correct endpoint URLs in `script.js`. Should target current page with POST data.

### Performance Optimization

- CSS and JS files are minified in production
- Bootstrap loaded via CDN for faster first load
- Images use `object-fit: contain` to maintain aspect ratios
- Session data serialized efficiently in PHP

### Security Best Practices

- All user input sanitized using `htmlspecialchars()` & `trim()`
- POST requests validated before processing
- Session-based state management (no client-side state manipulation)
- CSRF protection via session validation

## Deployment Checklist

- [ ] Copy project to web root directory
- [ ] Ensure PHP 7.4+ installed and enabled
- [ ] Verify session directory writable (`/tmp` or configured path)
- [ ] Test hero unlock functionality
- [ ] Test upgrade module with cores injection
- [ ] Verify Dark/Light theme persistence
- [ ] Check all external CDN links accessible
- [ ] Test on mobile devices (responsive design)
- [ ] Clear browser cache before final testing

## Quick Start Commands

```bash
# Start dev server (port 8001, full project structure)
cd c:\xampp\htdocs\internship2026\Practice_Assignment3_UpdatedMarvel
php -S localhost:8001

# Start with public folder only (port 8000)
php -S localhost:8000 -t public

# Test specific page
curl http://localhost:8001/public/index.php

# Test dossier page
curl http://localhost:8001/pages/dossier.php?id=ironman
```

## Credits & Attribution

- **Bootstrap 5.3**: https://getbootstrap.com
- **Bootstrap Icons**: https://icons.getbootstrap.com
- **Google Fonts**: Plus Jakarta Sans, Space Grotesk
- **PHP**: https://www.php.net

## License

Internal project for INTERNSHIP 2026 - Marvel Arena Pro Blueprint.

---

**Last Updated**: June 12, 2026  
**Version**: 1.0 (Complete)  
**Status**: ✅ Fully Functional & Tested
