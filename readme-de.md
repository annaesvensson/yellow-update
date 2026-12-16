# Update 1.0.9

Erweiterungen installieren, aktualisieren und deinstallieren. Erweiterung für Yellow. Entwickelt von Anna Svensson.

<p align="center"><img src="screenshot.png" alt="Bildschirmfoto" /></p>

## Wie man Erweiterungen installiert

Du kannst Erweiterungen als ZIP-Dateien herunterladen und in dein `system/extensions`-Verzeichnis kopieren. Entpacke die ZIP-Dateien nicht, sondern lasse sie unverändert. Öffnen deine Webseite im Webbrowser und klicke auf "Neu laden". Du kannst Erweiterungen auch in der [Befehlszeile](https://github.com/annaesvensson/yellow-install/tree/main/readme-de.md#wie-man-die-befehlszeile-benutzt) installieren. Öffne ein Terminalfenster. Gehe ins Installations-Verzeichnis, dort wo sich die Datei `yellow.php` befindet. Gib ein `php yellow.php install` gefolgt von weiteren Argumenten.

Es gibt [gepflegt Erweiterungen](https://github.com/annaesvensson?tab=repositories&type=public&sort=name), diese werden immer auf dem neusten Stand gehalten. Es gibt auch experimentelle Erweiterungen auf [Codeberg](https://codeberg.org/explore/repos?q=yellow-cms&topic=true&sort=moststars), [GitHub](https://github.com/topics/yellow-cms) und anderen Git-Hosting-Platformen. Du kannst selbst entscheiden, ob du experimentelle Erweiterungen auf deiner Webseite benutzen möchtest oder nicht. Denke daran dass experimentelle Erweiterungen per Hand aktualisiert werden müssen.

## Wie man Erweiterungen aktualisiert

Die erste Möglichkeit besteht darin, Erweiterungen im [Webbrowser](https://github.com/annaesvensson/yellow-edit/tree/main/readme-de.md) zu aktualisieren. Melde dich mit deinem Benutzerkonto an. Gehe in die Einstellungen und suche nach Aktualisierungen. Deine Webseite zeigt an, ob Aktualisierungen verfügbar sind. Du benötigst Update-Rechte, um Erweiterungen zu aktualisieren. Alle Benutzerkonten werden in der Datei `system/extensions/yellow-user.ini` gespeichert.

Die zweite Möglichkeit besteht darin, Erweiterungen in der [Befehlszeile](https://github.com/annaesvensson/yellow-install/tree/main/readme-de.md#wie-man-die-befehlszeile-benutzt) zu aktualisieren. Öffne ein Terminalfenster. Gehe ins Installations-Verzeichnis, dort wo sich die Datei `yellow.php` befindet. Gib ein `php yellow.php update`. Das zeigt an ob Aktualisierungen verfügbar sind. Zum Aktualisieren aller Erweiterungen gib ein `php yellow.php update all`. Du kannst wahlweise den Namen einer Erweiterung angeben.

Die dritte Möglichkeit besteht darin, Erweiterungen manuell zu aktualisieren. Lade Erweiterungen als ZIP-Dateien herunter und kopiere sie in dein `system/extensions`-Verzeichnis. Entpacke die ZIP-Dateien nicht, sondern lasse sie unverändert. Öffnen deine Webseite im Webbrowser und klicke auf "Neu laden". Das ist die einzigste Art um experimentelle Erweiterungen zu aktualisieren.

## Wie man Erweiterungen deinstalliert

Du kannst Erweiterungen als PHP-Dateien manuell entfernen. Du kannst Erweiterungen auch in der [Befehlszeile](https://github.com/annaesvensson/yellow-install/tree/main/readme-de.md#wie-man-die-befehlszeile-benutzt) deinstallieren. Öffne ein Terminalfenster. Gehe ins Installations-Verzeichnis, dort wo sich die Datei `yellow.php` befindet. Gib ein `php yellow.php uninstall` gefolgt von weiteren Argumenten.

Falls Dateien gelöscht werden, kannst du sie im `system/trash`-Verzeichnis wiederfinden.

## Wie man Erweiterungen anzeigt

Du kannst die aktuelle Version deiner Webseite im [Webbrowser](https://github.com/annaesvensson/yellow-edit/tree/main/readme-de.md) anzeigen. Melde dich mit deinem Benutzerkonto an. Gehe in die Einstellungen. Du kannst die installierten Erweiterungen in der [Befehlszeile](https://github.com/annaesvensson/yellow-install/tree/main/readme-de.md#wie-man-die-befehlszeile-benutzt) anzeigen. Öffne ein Terminalfenster. Gehe ins Installations-Verzeichnis, dort wo sich die Datei `yellow.php` befindet. Gib ein `php yellow.php about`. Du kannst wahlweise den Namen einer Erweiterung angeben.

<a id="logdatei"></a>Die Logdatei gibt einen Überblick über das was auf der Webseite passiert:

```
2026-09-28 14:13:07 info Install Yellow 1.0, PHP 8.4.26, Apache 2.4.68, Linux
2026-09-28 14:13:07 info Install extension 'Core 1.0.1'
2026-09-28 14:13:07 info Install extension 'Edit 1.0.2'
2026-09-28 14:13:07 info Install extension 'Markdown 1.0.2'
2026-09-28 14:13:07 info Install extension 'English 1.0.2'
2026-09-28 14:13:07 info Install extension 'German 1.0.2'
2026-09-28 14:13:07 info Install extension 'Swedish 1.0.2'
```

## Beispiele

Erweiterungen in der Befehlszeile installieren:

`php yellow.php install`  
`php yellow.php install gallery`  
`php yellow.php install english german swedish`  

Erweiterungen in der Befehlszeile aktualisieren:
 
`php yellow.php update`  
`php yellow.php update all`  
`php yellow.php update english german swedish`  

Erweiterungen in der Befehlszeile deinstallieren:

`php yellow.php uninstall`  
`php yellow.php uninstall gallery`  
`php yellow.php uninstall english german swedish`  

Erweiterungen in der Befehlszeile anzeigen:
 
`php yellow.php about`  
`php yellow.php about gallery`  
`php yellow.php about english german swedish`   

## Einstellungen

Die folgenden Einstellungen können in der Datei `system/extensions/yellow-system.ini` vorgenommen werden:

`UpdateInstalledRelease` = installierte Produktversion  
`UpdateInstalledFile` = Datei mit Aktualisierungseinstellungen für installierte Erweiterungen  
`UpdateMaintainedFile` = Datei mit Aktualisierungseinstellungen für gepflegte Erweiterungen  
`UpdateMaintainedUrl` = URL mit Aktualisierungen, `auto` für automatische Erkennung  
`UpdateExtensionFile` = Datei mit Erweiterungseinstellungen  
`UpdateEventPending` = ausstehende Ereignisse  
`UpdateEventDaily` = Zeitpunkt des nächsten täglichen Ereignisses  
`UpdateTrashTimeout` = Speicherung von gelöschten Dateien in Sekunden  

Die folgenden Dateien sind wichtig für die Funktionsweise der Webseite:

`system/extensions/yellow-system.ini` = Datei mit Systemeinstellungen  
`system/extensions/yellow-language.ini` = Datei mit Spracheinstellungen  
`system/extensions/yellow-user.ini` = Datei mit Benutzereinstellungen  
`system/extensions/yellow-website.log` = Logdatei der Webseite  

Die folgenden Dateien sind Teil des Aktualisieriungsmechanismus:

`system/extensions/yellow-update-installed.ini` = Datei mit Aktualisierungseinstellungen für installierte Erweiterungen  
`system/extensions/yellow-update-maintained.ini` = Datei mit Aktualisierungseinstellungen für gepflegte Erweiterungen  

## Danksagung

Diese Erweiterung verwendet [curl](https://github.com/curl/curl) von Daniel Stenberg. Danke für die nützliche Bibliothek.
