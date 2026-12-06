# CMS-Element erscheint nicht - Troubleshooting

## ✅ Checkliste zur Fehlerbehebung

### 1. Plugin-Status prüfen
```bash
bin/console plugin:list | grep WSC_SWPlugin_RecentlyViewed
```
**Erwartete Ausgabe:**
```
WSC_SWPlugin_RecentlyViewed   Yes   Yes   0.9.0
```
☐ Plugin ist installiert
☐ Plugin ist aktiviert

---

### 2. Administration-Assets KOMPILIEREN (WICHTIGSTER SCHRITT!)
```bash
# Im Shopware-Root-Verzeichnis ausführen:
./bin/build-administration.sh

# Falls Fehler auftreten:
bin/console bundle:dump
./bin/build-administration.sh
```

**Wartezeit:** 2-5 Minuten
☐ Befehl ohne Fehler durchgelaufen
☐ Kein "ERROR" in der Ausgabe

---

### 3. Cache komplett löschen
```bash
bin/console cache:clear
rm -rf var/cache/*
```
☐ Cache gelöscht

---

### 4. Browser-Cache löschen
1. Administration komplett schließen
2. Browser-Cache löschen (Strg+Shift+Delete)
3. Browser neu starten
4. Neu einloggen

☐ Browser-Cache gelöscht
☐ Neu eingeloggt

---

### 5. JavaScript-Konsole prüfen
1. Administration öffnen
2. F12 drücken → "Console" Tab
3. Nach Fehlern suchen (rote Meldungen)

☐ Keine JavaScript-Fehler

---

### 6. Element-Registrierung prüfen
In der Browser-Console (F12) eingeben:
```javascript
Shopware.Service('cmsService')._elements
```

Dann nach 'wsc-recently-viewed' suchen.

☐ Element ist registriert

---

### 7. Snippet-Registrierung prüfen
In der Browser-Console (F12) eingeben:
```javascript
Shopware.Locale.getLocaleRegistry()
```

Suche nach 'wsc-recently-viewed'

☐ Snippets sind registriert

---

### 8. Plugin neu installieren
Falls alles andere fehlschlägt:
```bash
bin/console plugin:uninstall WSC_SWPlugin_RecentlyViewed
bin/console plugin:install --activate WSC_SWPlugin_RecentlyViewed
bin/console cache:clear
./bin/build-administration.sh
```

☐ Plugin neu installiert

---

## 🐛 Häufige Probleme

### Problem 1: "Element erscheint nicht im CMS-Editor"
**Lösung:** Administration-Assets nicht kompiliert
```bash
./bin/build-administration.sh
```

### Problem 2: "JavaScript-Fehler in Console"
**Lösung:** Syntax-Fehler in JS-Dateien
- Prüfe die Fehlermeldung
- Zeige mir den genauen Fehler

### Problem 3: "Element ist da, aber ohne Namen/Icon"
**Lösung:** Snippets nicht geladen
- Prüfe ob Snippet-Dateien existieren
- Prüfe ob Shopware.Locale.extend() aufgerufen wird

### Problem 4: "Build schlägt fehl"
**Lösung:** Node.js/NPM-Probleme
```bash
# Node.js Version prüfen
node --version  # Sollte >= 18 sein

# NPM Cache leeren
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

---

## 📞 Debug-Informationen sammeln

Wenn nichts funktioniert, sammle diese Informationen:

```bash
# 1. Shopware Version
bin/console --version

# 2. PHP Version
php --version

# 3. Node.js Version
node --version

# 4. Plugin Status
bin/console plugin:list | grep WSC_SWPlugin_RecentlyViewed

# 5. Datei-Struktur
find src/Resources/app/administration -type f

# 6. Build-Log
./bin/build-administration.sh 2>&1 | tee build.log
```

Zeige mir die Ausgabe dieser Befehle!
