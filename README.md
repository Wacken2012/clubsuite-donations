# ClubSuite Donations

[![Nextcloud Version](https://img.shields.io/badge/Nextcloud-28--32-blue.svg)](https://nextcloud.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.1--8.3-purple.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-AGPL%20v3-green.svg)](LICENSE)

> 🎁 Spendenverwaltung und Bescheinigungen für gemeinnützige Vereine.

## 📋 Übersicht

ClubSuite Donations verwaltet Ihre Spenden rechtssicher:

- **Spendenerfassung**: Einmalspenden und Dauerspenden
- **Spender**: Verwaltung von Spendern (auch Nicht-Mitglieder)
- **Bescheinigungen**: Automatische Erstellung nach amtlichem Muster
- **Sammelbescheinigungen**: Jahresbescheinigungen für Dauerspender
- **Finanzamt-konform**: Nach aktuellen steuerlichen Vorschriften

## 🚀 Installation

### Über den Nextcloud App Store
1. **ClubSuite Core** muss installiert sein
2. Apps → Organisation → "ClubSuite Donations" suchen
3. Installieren und aktivieren

### Manuelle Installation
```bash
cd /path/to/nextcloud/apps
git clone https://github.com/ClubSuite-for-Nextcloud/clubsuite-donations.git
php occ app:enable clubsuite-donations
```

## 📦 Anforderungen

| Komponente | Version |
|------------|--------|
| Nextcloud | 28 - 32 |
| PHP | 8.1 - 8.3 |
| **clubsuite-core** | erforderlich |
| clubsuite-finance | empfohlen |

## 🔒 DSGVO / Datenschutz

- Spenderdaten DSGVO-konform verarbeitet
- Aufbewahrungsfristen nach steuerlichen Vorgaben
- Datenexport über Nextcloud Privacy API

## 📄 Lizenz

AGPL v3 – Siehe [LICENSE](LICENSE)

## 🐛 Bugs & Feature Requests

[GitHub Issues](https://github.com/ClubSuite-for-Nextcloud/clubsuite-donations/issues)

---

© 2026 Stefan Schulz
