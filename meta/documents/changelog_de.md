# Release Notes für EnderecoPlentyOneClient

## v1.1.0 (2026-12-15)

### Added

- Das Handbuch hat einen neuen, hervorgehobenen Abschnitt „Wichtig:
  häufige Fehler vermeiden" mit typischen Stolperfallen und einer
  Faustregel für Flows, die durch einen Auftragsstatus ausgelöst werden.

### Changed

- Neue Installationen prüfen standardmäßig nur noch über einen Flow:
  „Wann sollen Aufträge zur Prüfung vorgemerkt werden?" steht jetzt auf
  „Nur über einen Flow, den du selbst einrichtest". Bestehende
  Installationen behalten ihre gespeicherte Einstellung.
- Bei „Sofort, wenn ein Auftrag eingeht" merkt das Plugin Aufträge, die
  bereits mit einem höheren Status als dem Wartestatus hereinkommen, nicht
  mehr vor und lässt ihren Status unverändert. Solche Aufträge kannst du
  über einen Flow prüfen lassen.
- „Komplett anhalten" pausiert die Warteschlange nicht mehr, sondern gibt
  wartende Aufträge beim nächsten Lauf ungeprüft frei. Sie bekommen ihren
  vorherigen Status zurück, sofern sie noch auf dem Wartestatus stehen.
  Damit beim Deaktivieren des Plugins kein Auftrag auf dem Wartestatus
  hängen bleibt, vorher „Auslaufen lassen" oder „Komplett anhalten"
  wählen und warten, bis kein Auftrag mehr den Tag „Pending address
  validation" trägt.
- Die Warteschlange wird alle 15 statt alle 5 Minuten abgearbeitet, mit
  bis zu 200 statt 600 Aufträgen pro Stunde.
- Läufe der Warteschlange sind gegen Überschneidungen abgesichert: Es
  arbeitet immer nur ein Lauf gleichzeitig die Warteschlange ab, damit
  kein Auftrag doppelt geprüft wird.

### Fixed

- Scheitert eine Prüfung in allen Versuchen, etwa weil kein oder ein
  falscher API-Schlüssel eingetragen ist, bekommt der Auftrag jetzt den
  Zielstatus von „keine Adresse gefunden", statt immer auf seinen
  vorherigen Status zurückzugehen.
- Schlägt ein Einrichtungsschritt beim Bereitstellen fehl, wird er beim
  nächsten Bereitstellen wiederholt.
- Name, Marketplace-Texte und Lizenz (AGPL-3.0-or-later) sind jetzt in
  allen Plugin-Dateien einheitlich angegeben.

### TODO

- Plugin-Set nach dem Update bereitstellen.
- Löst bei dir ein Auftragsstatus einen Flow mit der Aktion „Auftrag zur
  Adressprüfung vormerken" aus, prüfe deine Konfiguration anhand der
  Faustregel im Handbuch (Abschnitt „Wichtig: häufige Fehler vermeiden").

## v1.0.1 (2026-11-11)

### Changed

- Die Tags „Address validation pending" und „Address validation failed"
  heißen jetzt „Pending address validation" und „Failed address
  validation". In der Auftragsübersicht werden lange Tag-Namen gekürzt,
  und beide alten Namen wurden zu „Address valid..." - mit dem
  Unterscheidungswort am Anfang bleiben sie auseinanderzuhalten.
- Das Plugin gibt PHP 8.0 als Mindestversion an und wird damit als „PHP 8
  Kompatibilität vom Entwickler geprüft" gekennzeichnet.

### Fixed

- Der veraltete Aufruf `curl_close()` wurde entfernt (deprecated ab PHP
  8.5, seit PHP 8.0 ohne Wirkung). Am Verhalten ändert sich nichts.
- Das Plugin meldet sich beim endereco-Service mit der richtigen Version
  statt mit 0.1.0.

### TODO

- Plugin-Set nach dem Update bereitstellen.
- Die neuen Tags legt das Plugin beim ersten Bedarf selbst an. Die Tags
  mit den alten Namen nimmt es nicht mehr ab: Aufträge, die beim Update
  noch „Address validation pending" tragen, behalten diesen Tag auch nach
  der Prüfung - hier den alten Tag von Hand entfernen.
- Trägt kein Auftrag mehr die alten Tags, können sie gelöscht werden.

## v1.0.0 (2026-09-24)

### Added

- Erstveröffentlichung.
- Internationale Adressprüfung für Auftragsadressen.
- Automatische Übernahme sicherer, eindeutiger Korrekturen an Straße,
  Ort, Postleitzahl, Zusatzzeile und Bundesland.
- Automatische Auftragsstatus-Umstellung nach der Prüfung auf einen
  konfigurierbaren Zielstatus.
- Tags am Auftrag, an denen sich das Prüfergebnis in der
  Auftragsübersicht ablesen lässt.
- Kommentar am Auftrag mit dem Ergebnis der Prüfung im Klartext,
  optional abschaltbar.
- Vollständiges Prüfergebnis in den Auftragseigenschaften, auch als
  Rückweg, um eine Korrektur zurückzunehmen.
- Ein Auftrag kann automatisch bei Eingang zur Prüfung vorgemerkt
  werden.
- Alternativ per Flow-Baustein, mit dem du selbst bestimmst, wann
  geprüft wird, etwa erst nach Zahlungseingang oder um einen bereits
  geprüften Auftrag gezielt erneut prüfen zu lassen.

### TODO

- Im Konfigurationstab „endereco-Schnittstelle" den eigenen API-Schlüssel
  eintragen und speichern.
- Prüfen, ob das Plugin-Set mit einem Mandanten verknüpft ist - ohne
  diese Verknüpfung läuft kein Plugin-Code.
