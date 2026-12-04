# Nachnahme

Bieten Sie Nachnahme mit konfigurierbaren Gebühren und Bestellgrenzen nach Versanddienstleister, Lieferzone und Währung an.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Überblick

Nachnahmezahlung mit einer Gebühr, die bei Bestelländerungen erhalten bleibt.

## Hauptfunktionen

Die erste passende Regel gilt. Beträge verwenden die Standardwährung des Shops. Angebotsgrenzen verwenden Produkte nach Produkt- und Warenkorbrabatten einschließlich Steuern, ohne Versand, Geschenkverpackung oder Nachnahmegebühr. Gebührenberechnung und Gebührenfrei ab verwenden den gesamten Warenkorbwert vor der Nachnahmegebühr. PrestaShop wendet Gutscheine nativ an; geteilte Sendungen bleiben nicht unterstützt.

## Unterstützte Versionen

PrestaShop 8.x · PrestaShop 9.x

## Installation

Sichern und im Testshop prüfen. Installations-ZIP und SHA256 aus den GitHub-Release-Anlagen laden, Prüfsumme kontrollieren und im Modulmanager hochladen. Nicht das automatische Source code ZIP installieren.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Konfiguration

Jeder Shop hat eigene Regeln und Gebührenprodukte. Wählen Sie einen Shop aus, um Nachnahme einzurichten.

**Einstellungen → Nachnahmeregeln → Neue Regel hinzufügen**

- **Neue Regel hinzufügen**. Neue Regel hinzufügen öffnet ein separates leeres Formular und blendet die Tabelle aus.
- **Versanddienstleister**. Wählen Sie den Versanddienstleister, für den diese Regel gilt. Die Dienstleisterreferenz bleibt erhalten, wenn PrestaShop eine neue Dienstleisterversion erstellt. Legen Sie für unterschiedliche Dienstleister getrennte Regeln an.
- **Versandzone**. Wählen Sie die geografische Zone der Lieferadresse. Nur ein passender Dienstleister und eine passende Zone können diese Regel auswählen; die erste aktive passende Regel gilt.
- **Erlaubte Währungen**. Wählen Sie die aktiven Währungen, in denen diese Regel angeboten werden darf. Mindestens eine Währung muss ausgewählt sein; eine leere Auswahl passt zu keiner Währung. Geldbetragsgrenzen verwenden weiterhin die Standardwährung des Shops.
- **Aktiv**. Ein macht diese Regel anwendbar. Aus erhält die Regel, schließt sie aber von der Zuordnung im Bestellvorgang aus. Prüfen Sie die Reihenfolge, wenn mehrere Regeln passen.

- **Gebührentyp**. Wählen Sie eine feste Gebühr oder einen Prozentsatz. Grundlage ist der gesamte rabattierte Warenkorbbetrag einschließlich Steuern, Versand und Geschenkverpackung, ohne Nachnahmegebühr; die Angebotsgrenzen beziehen sich separat nur auf die Produkte. Die nominelle Gebühr wird direkt im Checkout bei der Zahlungsart Nachnahme angezeigt. Die Bestellung wird mit der regulären Checkout-Schaltfläche bestätigt, ohne zusätzliche Bestätigungsseite des Moduls.
  - **Fester Betrag**. Addieren Sie den eingegebenen Geldbetrag als Gebühr.
  - **Prozentsatz**. Berechnen Sie den eingegebenen Prozentsatz der zulässigen Warenkorbgrundlage; 2 bedeutet zwei Prozent.
- **Gebühr**. Geben Sie für Festbetrag einen nicht negativen Betrag oder für Prozentsatz einen Wert von 0 bis 100 ein. Bis zu sechs Nachkommastellen sind zulässig.
- **Steuerregelgruppe der Gebühr**. Wählen Sie die vorhandene PrestaShop-Steuerregelgruppe für die Gebühr; Keine Steuer wendet keine Steuergruppe an. Die Steuerregeln bestimmen die resultierende Gebührensteuer, nicht dieses Handbuch.
- **Eingegebene Gebühr enthält Steuern**. Ein behandelt die eingegebene Gebühr einschließlich Steuer. Aus behandelt sie ohne Steuer. Wählen Sie die passende Steuerregelgruppe und prüfen Sie den resultierenden Preis im Bestellvorgang.

- **Anbieten ab**. Mindestproduktwert für das Anbieten von Nachnahme, einschließlich Steuern und nach nativen Produktrabatten und Warenkorbgutscheinen. Versand, Geschenkverpackung und Nachnahme-Serviceprodukte sind ausgeschlossen. Geben Sie den Betrag in der Standardwährung des ausgewählten Shops ein. Der genaue Mindestbetrag ist zulässig; null deaktiviert eine positive Untergrenze. Beispiel: Bei mindestens 15 EUR und rabattierten Produkten im Wert von 10 EUR wird Nachnahme nicht angeboten, auch wenn Versand den Bestellwert erhöht.
- **Anbieten bis (0 = unbegrenzt)**. Höchstproduktwert für das Anbieten von Nachnahme auf derselben rabattierten, steuerhaltigen Produktbasis wie das Minimum. Der genaue Höchstbetrag ist zulässig; ein höherer Betrag blendet Nachnahme aus. Geben Sie den Betrag in der Standardwährung des Shops ein. Null bedeutet unbegrenzt; ein positives Maximum darf nicht unter dem Minimum liegen. Grenzen und Gutscheine werden bei der Bestellbestätigung erneut geprüft.
- **Kostenlos ab (0 = deaktiviert)**. Ab diesem gesamten rabattierten Warenkorbbetrag einschließlich Steuern, Versand und Geschenkverpackung, ohne Nachnahmegebühr, berechnet die passende Regel keine Nachnahmegebühr. Null deaktiviert die Gebührenfreigrenze, nicht die Regel.

- **Speichern**. Speichern prüft die geöffnete Regel, speichert sie für den ausgewählten Shop und zeigt wieder die Tabelle. Das Ändern von Feldern oder Schaltern allein speichert nichts. Zurück zu den Regeln verwirft nicht gespeicherte Änderungen.
- **Bearbeiten**. Das Stiftsymbol in einer Regelzeile öffnet das vorausgefüllte Formular ohne Tabelle. Speichern aktualisiert diese Regel an ihrer bisherigen Position und erstellt keine Kopie. Wenn ein anderer Administrator die Liste ändert, laden Sie sie vor dem Speichern neu.
- **Ausgewählte Regel löschen**. Das Löschsymbol in der ausgewählten Zeile öffnet einen Bestätigungsdialog. Die Bestätigung entfernt nur diese Regel dauerhaft aus dem ausgewählten Shop; Abbrechen oder die Escape-Taste lässt sie unverändert. Die übrigen Regeln behalten ihre Reihenfolge. Laden Sie die Liste neu, falls sie in einem anderen Browser-Tab geändert wurde.
- **Zurück zu den Regeln**. Zurück zu den Regeln zeigt wieder die Tabelle, ohne das geöffnete Formular zu speichern. Nicht gespeicherte Änderungen werden verworfen.

**Handbuch**. Suchen Sie dieselbe Registerkarte und denselben Einstellungsnamen wie im Konfigurationsformular. Jeder Eintrag erklärt die Wirkung, die Eingabe und die verfügbaren Optionen. Ändern Sie die Einstellungen für einen Shop und verwenden Sie anschließend die Schaltfläche Speichern des jeweiligen Abschnitts.

## Verwendung

Bezahlen Sie den Gesamtbetrag der Bestellung bei der Zustellung an den Versanddienstleister.

**Anfangsstatus der unbezahlten Bestellung**. Das Modul verwendet für jede Nachnahmebestellung automatisch den Status Nachnahmebestellung, auch bei bestehenden Regeln. Die Bestellung wird bestätigt, bleibt aber unbezahlt. Kundenbenachrichtigungen per E-Mail sind aktiviert und verwenden die Systemvorlage order_conf. Hier ist kein anderer Status wählbar. Shops teilen denselben Status; bestehende Bestellungen bleiben unverändert.

## Tests und Prüfung

Legen Sie im Testshop je eine Nachnahmebestellung als Gast und mit Kundenkonto an. Prüfen Sie die exakten Betragsgrenzen, einen Gutschein, einen Warenkorb unter dem Mindestbetrag und einen Warenkorb ohne Nachnahmegebühr. Prüfen Sie Endbetrag, Gebührenposition, unbezahlten Nachnahmestatus, Rechnung und E-Mails.

## Fehlerbehebung

Fehlt Nachnahme, prüfen Sie Shop, Aktivierung und Reihenfolge der Regeln, Versanddienstleister, Lieferzone, Währung und rabattierten Warenwert. Falls keine Bestellung entsteht, laden Sie die Kasse neu und versuchen Sie es mit dem aktuellen Warenkorb erneut. Prüfen Sie den letzten Moduleintrag unter Erweiterte Einstellungen → Protokolle.

## Aktualisierungen

Sichern, geprüftes ZIP zunächst testen und Abnahme wiederholen. Die Versionsprüfung installiert keine Updates automatisch.

## Lizenz

[MIT License](LICENSE)

PrestaShop-Modul von [joobox.eu](https://joobox.eu/)

## Autor und Support

Dieses kostenlose GitHub-Modul bietet keinen individuellen technischen Support. Installation, Konfiguration, Produktionstests, Updates und Fehlerbehebung sind kostenpflichtige Joobox-PrestaShop-Cloud-Leistungen oder ausdrücklich mit JOO INTERNET MEDIA LTD vereinbarte Dienste.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
