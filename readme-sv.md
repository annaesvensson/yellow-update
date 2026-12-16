# Update 1.0.9

Installera, uppdatera och avinstallera tillägg. Tillägg för Yellow. Utvecklad av Anna Svensson.

<p align="center"><img src="screenshot.png" alt="Skärmdump" /></p>

## Hur man installerar tillägg

Du kan ladda ner tillägg som ZIP-filer och kopiera dem till din `system/extensions` mapp. Packa inte upp ZIP-filer, lämna dem oförändrade. Öppna din webbplats i en webbläsare och klicka på "Ladda om". Du kan också installera tillägg på [kommandoraden](https://github.com/annaesvensson/yellow-install/tree/main/readme-sv.md#hur-man-använder-kommandoraden). Öppna ett terminalfönster. Gå till installationsmappen där filen `yellow.php` finns. Skriv `php yellow.php install` följt av fler argument.

Det finns [underhållna tillägg](https://github.com/annaesvensson?tab=repositories&type=public&sort=name), som alltid hålls uppdaterade. Det finns även experimentella tillägg på [Codeberg](https://codeberg.org/explore/repos?q=yellow-cms&topic=true&sort=moststars), [GitHub](https://github.com/topics/yellow-cms) och andra Git-hostingplattformar. Du kan själv bestämma om du vill använda experimentella tillägg på din webbplats eller inte. Tänk på att man måste uppdatera experimentella tillägg manuellt. 

## Hur man uppdaterar tillägg

Det första alternativet är att uppdatera tillägg i en [webbläsare](https://github.com/annaesvensson/yellow-edit/tree/main/readme-sv.md). Logga in med ditt användarkonto. Gå till inställningarna och leta efter uppdateringar. Din webbplats kommer att visas om uppdateringar är tillgängliga. Du måste ha uppdateringsrättigheter för att uppdatera tillägg. Alla användarkonton lagras i filen `system/extensions/yellow-user.ini`.

Det andra alternativet är att uppdatera tillägg på [kommandoraden](https://github.com/annaesvensson/yellow-install/tree/main/readme-sv.md#hur-man-använder-kommandoraden). Öppna ett terminalfönster. Gå till installationsmappen där filen `yellow.php` finns. Skriv `php yellow.php update`. Detta kommer att visa om det finns uppdateringar tillgängliga. För att uppdatera alla tillägg skriv `php yellow.php update all`. Du kan valfritt lägga till namnet på ett tillägg.

Det tredje alternativet är att uppdatera tillägg manuellt. Ladda ner tillägg som ZIP-filer och kopiera dem till din `system/extensions` mapp. Packa inte upp ZIP-filer, lämna dem oförändrade. Öppna din webbplats i en webbläsare och klicka på "Ladda om". Detta är det enda sättet att uppdatera experimentella tillägg.

## Hur man avinstallerar tillägg

Du kan manuellt ta bort tillägg som PHP-filer. Du kan också avinstallera tillägg på [kommandoraden](https://github.com/annaesvensson/yellow-install/tree/main/readme-sv.md#hur-man-använder-kommandoraden). Öppna ett terminalfönster. Gå till installationsmappen där filen `yellow.php` finns. Skriv `php yellow.php uninstall` följt av fler argument.

Om filer raderas kan du hitta dem i `system/trash` mappen. 

## Hur man visar tillägg

Du kan visa den aktuella versionen av din webbplats i en [webbläsare](https://github.com/annaesvensson/yellow-edit/tree/main/readme-sv.md). Logga in med ditt användarkonto. Gå till inställningarna. Du kan visa de installerade tilläggen på [kommandoraden](https://github.com/annaesvensson/yellow-install/tree/main/readme-sv.md#hur-man-använder-kommandoraden). Öppna ett terminalfönster. Gå till installationsmappen där filen `yellow.php` finns. Skriv `php yellow.php about`. Du kan valfritt lägga till namnet på ett tillägg.

<a id="loggfil"></a>Loggfilen visar en översikt över vad som händer på webbplatsen:

```
2026-09-28 14:13:07 info Install Yellow 1.0, PHP 8.4.26, Apache 2.4.68, Linux
2026-09-28 14:13:07 info Install extension 'Core 1.0.1'
2026-09-28 14:13:07 info Install extension 'Edit 1.0.2'
2026-09-28 14:13:07 info Install extension 'Markdown 1.0.2'
2026-09-28 14:13:07 info Install extension 'English 1.0.2'
2026-09-28 14:13:07 info Install extension 'German 1.0.2'
2026-09-28 14:13:07 info Install extension 'Swedish 1.0.2'
```

## Exempel

Installera tillägg på kommandoraden:

`php yellow.php install`  
`php yellow.php install gallery`  
`php yellow.php install english german swedish`  

Uppdatera tillägg på kommandoraden:
 
`php yellow.php update`  
`php yellow.php update all`  
`php yellow.php update english german swedish`  

Avinstallera tillägg på kommandoraden:

`php yellow.php uninstall`  
`php yellow.php uninstall gallery`  
`php yellow.php uninstall english german swedish`  

Visa tillägg på kommandoraden:
 
`php yellow.php about`  
`php yellow.php about gallery`  
`php yellow.php about english german swedish`  

## Inställningar

Följande inställningar kan konfigureras i filen `system/extensions/yellow-system.ini`:

`UpdateCurrentRelease` = installerad produktversion  
`UpdateInstalledFile` = fil med uppdateringsinställningar för installerade tillägg  
`UpdateMaintainedFile` = fil med uppdateringsinställningar för underhållna tillägg  
`UpdateMaintainedUrl` = URL med uppdateringar, `auto` för automatisk detektering  
`UpdateExtensionFile` = fil med tilläggsinställningar  
`UpdateEventPending` = väntande händelser  
`UpdateEventDaily` = tid för nästa dagliga händelse  
`UpdateTrashTimeout` = lagring av raderade filer i sekunder  

Följande filer är viktiga för webbplatsens funktion:

`system/extensions/yellow-system.ini` = fil med systeminställningar  
`system/extensions/yellow-language.ini` = fil med språkinställningar  
`system/extensions/yellow-user.ini` = fil med användarinställningar  
`system/extensions/yellow-website.log` = webbplatsens loggfil  

Följande filer är del av uppdateringsmekanismen:

`system/extensions/yellow-update-installed.ini` = fil med uppdateringsinställningar för installerade tillägg  
`system/extensions/yellow-update-maintained.ini` = fil med uppdateringsinställningar för underhållna tillägg  

## Tack

Detta tillägg använder [curl](https://github.com/curl/curl) av Daniel Stenberg. Tack för det användbara biblioteket.
