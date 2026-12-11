# Offen für die Festplatte (Word, PDF, Verlaufspläne)

Diese Liste wird von den Website-Skills geführt und von `/website-update-hdd` abgearbeitet.
Seit Dez. 2026 werden Word-Dateien, PDFs und Verlaufspläne auf Ulfs Rechner **nur** mit `/website-update-hdd` angeglichen.
Die PDFs auf der Website (`erklaerungen/pdf/`) hinken bis dahin hinterher.

Letzter Abgleich mit der Festplatte: 09.12.2026 (Word-Update AB 7 aus `UB_am_11-12-2026`: neuer Titel „Technische Arbeit und Wirkungsgrad aus dem T-s-Diagramm“, A1–A4 und Zusatz 5/6 neu formuliert, Vergleich mit den Tafel-Schätzungen gestrichen; Erklärungen E2 „≈ 48 Kästchen“; Hilfekarten, Lösungen, Lösungszettel und Lösungsseite angeglichen. Vorher: 07.12.2026 AB 7 Kästchenzählen)

## Digital offen (Eingabebereich der Aufgabenseiten)

Seit 06.12.2026 ändert kein Skill den digitalen Eingabebereich (Kästen „Ihre Bearbeitung“, Prüfdaten `SOL`, Speicher-Schlüssel). Was dort deshalb nicht mehr zur Aufgabenstellung passt, hier notieren (AB, Aufgabe, was fehlt):

- AB 7, Aufgabe 5 ist seit 07.12.2026 Zusatzaufgabe (Text und Überschrift auf der Website angepasst). Im Eingabebereich hat der Kasten zu Aufgabe 5 noch nicht die Klasse `za`, und die Prüfdaten `SOL` behandeln Aufgabe 5 evtl. noch als Pflichtaufgabe (Punktzählung, „Fertig?“).

## Offen

### AB 8 (offen)
- AB 8 verlinkt noch `ab7b_aufgaben.html#m2` (h-s-Diagramm, gibt es in AB 7 nicht mehr) – bei AB 8 klären; danach `ab7a_/ab7b_aufgaben.html` ins Archiv.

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
