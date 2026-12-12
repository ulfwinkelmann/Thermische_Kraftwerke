# Offen für die Festplatte (Word, PDF, Verlaufspläne)

Diese Liste wird von den Website-Skills geführt und von `/website-update-hdd` abgearbeitet.
Seit Dez. 2026 werden Word-Dateien, PDFs und Verlaufspläne auf Ulfs Rechner **nur** mit `/website-update-hdd` angeglichen.
Die PDFs auf der Website (`erklaerungen/pdf/`) hinken bis dahin hinterher.

Letzter Abgleich mit der Festplatte: 12.12.2026 (AB 8 neu: `08_…_A.docx/.pdf` und `08_…_B.docx/.pdf` ersetzen `08_Mehr_Strom_aus_derselben_Kohle.docx/.pdf` (alte Fassung in `_archive/2026-12-12_vor_HDD-Update_AB8`); Hilfekarten und Lösungen neu; Erklärungen jetzt als Papierfassung wie AB 7: neue `08_…_Erklaerungen.docx` (E1 mit sechs Diagrammen + Text, E2 Flächen/Tafel), PDF daraus; PDF-Links auf A/B umgestellt. Vorher: 09.12.2026 Word-Update AB 7)

## Digital offen (Eingabebereich der Aufgabenseiten)

Ausnahme AB 8 (11.12.2026, von Ulf freigegeben): Eingabebereich, Prüfdaten und Speicher für Blatt A (`tk-ab8av1`) und Blatt B (`tk-ab8bv1`) neu gebaut; nichts offen.

Seit 06.12.2026 ändert kein Skill den digitalen Eingabebereich (Kästen „Ihre Bearbeitung“, Prüfdaten `SOL`, Speicher-Schlüssel). Was dort deshalb nicht mehr zur Aufgabenstellung passt, hier notieren (AB, Aufgabe, was fehlt):

- AB 7, Aufgabe 5 ist seit 07.12.2026 Zusatzaufgabe (Text und Überschrift auf der Website angepasst). Im Eingabebereich hat der Kasten zu Aufgabe 5 noch nicht die Klasse `za`, und die Prüfdaten `SOL` behandeln Aufgabe 5 evtl. noch als Pflichtaufgabe (Punktzählung, „Fertig?“).

## Offen

### AB 8 – noch offen nach dem Abgleich vom 12.12.2026
- **Präsentation** `08_…_Praesentation.pptx` ist noch auf dem alten Stand (Kraftwerk B, 27 % → 43 %, alte Aufgaben 1–4). Nicht angefasst – Ulf entscheidet, ob neu (Vorlage: AB 7).
- Verlaufsplan AB 8: braucht Ulf nicht (12.12.2026), entfällt.
- Lösungszettel AB 8 entfällt (12.12.2026): Ulf nutzt nur `08_…_Loesungen.docx/.pdf`; alter Zettel liegt in `_archive/2026-12-12_vor_HDD-Update_AB8/`.
- Dampftafel-Werte geprüft (12.12.2026, NIST/IAPWS-95, NISTIR 5078): 5 bar Sättigung exakt; 100 bar/600 °C exakt; 200 bar/550 °C 3395,9/6,3384 (wir: 3396,2/6,3390); 20 bar/550 °C 3579,0/7,5724 (wir linear 3579,5/7,5690). Abweichungen ≤ 0,5 kJ/kg, bleibt so.

### Festplatte offen (AB 7)
- `07_…_Praesentation.pptx` (UB-Ordner): Titel/Aufgabentexte evtl. noch alt („Technische Arbeit aus dem T-s-Diagramm“) – nicht angefasst.
- Verlaufsplan `07_…_Verlaufsplan_ohne_App.md` (Obsidian) beschreibt noch die Schätzrunde an der Tafel; Ulfs UB-Entwurf `07_…_Verlaufsplan.docx` (08.12.) hat den neuen Einstieg (Carnot und Ingenieur). Nur der Titel wurde angepasst.
- `07_…_Praesentation_ohne_App.pdf` (UB-Ordner): stammt vom 06.12. und passt nicht mehr zur pptx (Ulfs Änderungen vom 07.12. und Folien 6, 8, 11 neu). In PowerPoint exportieren.

### Nur online (nichts auf der Festplatte nötig)
- Neu (11.12.2026, auf Ulfs Wunsch, Ausnahme von der Sperre des digitalen Bereichs): „Lernprodukt als PDF herunterladen“ in AB 1–13 lädt die PDF direkt herunter (Bibliothek `erklaerungen/lib/html2pdf.bundle.min.js`, auf dem eigenen Server) statt der Druckansicht; Dateiname `Lernprodukt_AB_N_Name….pdf`, Seitenzahlen unten. Klappt der Download nicht, öffnet sich wie früher die Druckansicht. Nur die Zeile mit `window.print` und der Knopftext wurden geändert, Speicher, Prüfwerte und Eingabefelder nicht. Papierfassung nicht betroffen.
- Neu (10.12.2026): Zusatzmaterial zu Kapitel 3 „T-s-Diagramm-Trainer“ (`erklaerungen/ts_trainer.html`, Vorschaubild `ts_trainer.jpg`): 9 Schritte mit Kontrolle, ohne „Lösung zeigen“ (Blockschaltbild einzeln, Bereiche/Linien/Isotherme/Isentrope/Achsen, Punkte 1, 2, 3 = 4 mit Einrasten bei ± 25 K / ± 0,5 kJ/(kg·K), Linien einsetzen, Dampfgehalt x₂, Lückentext, Flächen A–E für q_zu/q_ab/w_t, Kästchenzählen, Maßnahmen aus AB 8 einzeln inkl. Zwischenüberhitzung, zum Schluss Wirkungsgrad). Überarbeitet am 10.12.2026 nach Ulfs Rückmeldung. Steht als Abschluss von Kapitel 3 in der Übersicht (Kapitel 6), in `zusatz.html` und im Zusatz-Kasten der Erklärseite AB 8. Seit 10.12.2026 nachmittags auf Ulfs Wunsch **ohne Sperre**: sichtbar und aufrufbar, auch wenn AB 8 noch nicht freigegeben ist (vorher `data-abs="8"` an Chip/Eintrag und Sperrhinweis auf der Seite). Schritt 9 enthält auch Zwischenüberhitzung und Speisewasservorwärmung (ein Vorwärmer bei 5 bar, vereinfacht: η ≈ 43,1 → 45,9 %). Speicher-Schlüssel `tk-tstrainer1`. Keine Word-/PDF-Fassung nötig; falls Ulf es im Verlaufsplan erwähnen möchte, dort nachtragen.
- AB 7 Erklärungen, Blockschaltbild im interaktiven T-s-Diagramm: Kondensator mittig unter dem Turbinenaustritt (unten rechts), Punkt 2 daneben (07.12.2026). In den Erklärungen (Word/PDF) schon nachgezogen. AB 5/6 haben noch die alte Lage (Rohr trifft die rechte obere Ecke des Kondensators).
- AB 6 Erklärungen, interaktives T-s-Diagramm: Die 200-bar-Isobare (und alle anderen überhitzten Isobaren) wird jetzt monoton kubisch statt linear zwischen den Tabellenpunkten interpoliert; keine Knicke mehr bei 400, 450 und 500 °C. Werte an den Stützstellen unverändert (07.12.2026). Geprüft: Die Erklärungs-Docx und -PDF enthalten keine 200-bar-Linie (nur Kreisprozess bei 100 bar und 0,05 bar), daher keine Festplatten-Änderung.
- AB 5/6/7 Erklärungen: Blockschaltbild in den interaktiven T-s-Diagrammen jetzt auch am Handy (schmale Diagramme: kleiner, ohne Bauteilnamen, nur Symbole und Punkte 1–4) (05.12.2026).
- AB 5 E2 (interaktive Glocke): Beschriftung „← Taulinie (x = 1)“ jetzt rechts neben der Taulinie statt links daran (05.12.2026).
- Archiv `archiv/` (05.12.2026): verschlüsselte Seiten, nur mit Lehrkraft-Login oder Lösungs-Passwort; enthält die alte AB-7-Fassung, die alten Lösungen und den Entwurf.
- AB 5 E2: Blockschaltbild im Glocken-Diagramm.
- AB 5/6/7 Erklärungen: Blockschaltbild in den interaktiven T-s-Diagrammen – Turbinenaustritt jetzt unten rechts (05.12.2026).

## Für andere ABs übernehmen (aus AB 8, 11.12.2026; nur nach Freigabe des digitalen Bereichs durch Ulf)
- Lernprodukt-PDF im HvK-Layout: Kopf mit Logo (aus der Präsentationsvorlage, `ppt/media/image1.svg`), „Heinrich-von-Kleist-Gymnasium Bochum · Technik Q1 · Thermische Kraftwerke“, Titel, Untertitel „Lernprodukt · …“, Kasten Name/Datum, Fußzeile mit Linie und Seitenzahl (Vorlage: `ab8_aufgaben.html`, Stil `#ab8-lp`, Konstante `LOGO`).
- Nur ein Namensfeld („Name“), „Partner:in“ entfällt.
- Reiter „A Aufgaben …“ ohne `#aufgaben` verlinken (sonst ist die Reiterleiste am Handy weggescrollt).
- Hinweis „Nutzen Sie zwei iPads: eins für die Erklärungen, eins zum Eintragen“ statt „zweiter Tab“.
- Kästchenzählen digital zum Antippen (Widget `zaehlen` in AB 8 Blatt A, `zaehlen8` in E2) statt Zeichenfläche – z. B. AB 7 Aufgaben 1–4 und E2.
- Blockschaltbilder: Turbine oben links rein, unten rechts raus; Punkt 4 zwischen Pumpe und Dampferzeuger – in allen ABs/Trainer prüfen.

## Gemeinsamer Baustein der Aufgabenseiten (12.12.2026, nur online)
- `erklaerungen/lernprodukt.js` lädt in AB 1–8 Kopf mit HvK-Logo, Name + Datum und Fußzeile des Lernprodukts. Änderungen am Lernprodukt künftig nur dort.
- In AB 1–8 nur noch ein Namensfeld (Partner:in ausgeblendet), Hinweis „Nutzen Sie zwei iPads …“ bei „Zu zweit“.
- Reiter/Weiter-Links aller ABs ohne `#aufgaben` (Reiter am Handy sichtbar).
- Eingabefelder, Prüfdaten und Speicherschlüssel unverändert → gespeicherte Einträge bleiben. Word/PDF nicht betroffen.
