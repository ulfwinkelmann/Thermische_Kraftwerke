# Offen für die Festplatte (Word, PDF, Verlaufspläne)

Diese Liste wird von den Website-Skills geführt und von `/website-update-hdd` abgearbeitet.
Seit Dez. 2026 werden Word-Dateien, PDFs und Verlaufspläne auf Ulfs Rechner **nur** mit `/website-update-hdd` angeglichen.
Die PDFs auf der Website (`erklaerungen/pdf/`) hinken bis dahin hinterher.

Letzter Abgleich mit der Festplatte: 09.12.2026 (Word-Update AB 7 aus `UB_am_11-12-2026`: neuer Titel „Technische Arbeit und Wirkungsgrad aus dem T-s-Diagramm“, A1–A4 und Zusatz 5/6 neu formuliert, Vergleich mit den Tafel-Schätzungen gestrichen; Erklärungen E2 „≈ 48 Kästchen“; Hilfekarten, Lösungen, Lösungszettel und Lösungsseite angeglichen. Vorher: 07.12.2026 AB 7 Kästchenzählen)

## Digital offen (Eingabebereich der Aufgabenseiten)

Ausnahme AB 8 (11.12.2026, von Ulf freigegeben): Eingabebereich, Prüfdaten und Speicher für Blatt A (`tk-ab8av1`) und Blatt B (`tk-ab8bv1`) neu gebaut; nichts offen.

Seit 06.12.2026 ändert kein Skill den digitalen Eingabebereich (Kästen „Ihre Bearbeitung“, Prüfdaten `SOL`, Speicher-Schlüssel). Was dort deshalb nicht mehr zur Aufgabenstellung passt, hier notieren (AB, Aufgabe, was fehlt):

- AB 7, Aufgabe 5 ist seit 07.12.2026 Zusatzaufgabe (Text und Überschrift auf der Website angepasst). Im Eingabebereich hat der Kasten zu Aufgabe 5 noch nicht die Klasse `za`, und die Prüfdaten `SOL` behandeln Aufgabe 5 evtl. noch als Pflichtaufgabe (Punktzählung, „Fertig?“).

## Offen

### AB 8 neu aufgebaut (11.12.2026, Commit „AB 8: neues E1 …“)
Auf Ulfs Wunsch komplett umgebaut; Ausgangsprozess ist jetzt **unser Kraftwerk** (100 bar, 550 °C, 0,05 bar, η = 42,9 %) statt Kraftwerk B. Word, PDFs, Verlaufsplan, Hilfekarten, Lösungszettel fehlen noch:
- **Aufteilung in zwei Aufgabenblätter**: `08_Mehr_Strom_aus_derselben_Kohle.docx` → Blatt A (Flächen, Website `ab8_aufgaben.html`) und Blatt B (Enthalpien, Website `ab8b_aufgaben.html`), z. B. `08_…_A.docx` und `08_…_B.docx` (Dateinamen mit Ulf klären). Danach die PDF-Links „⬇ PDF A + M“ in `ab8.html`, `ab8_aufgaben.html`, `ab8b_aufgaben.html` und auf der Übersicht (`index.html`, Karte AB 8) auf die neuen PDFs umstellen – bis dahin zeigen sie auf die alte PDF.
- **Seit 11.12. spät: auf 25–30 min gekürzt.** Gemeinsam 1–2 (ca. 15 min): 1 = Tabelle, 2 = alle Maßnahmen + warum hoher Druck nur mit ZÜ. Blatt A: Pflicht 3 = ZÜ-Kästchen (M 1 = ZÜ-Diagramm), Zusatz 4 Kondensator (M 2), 5 Warum steigt η, 6 Grenzen, 7 Aussage. Blatt B: Pflicht 3 = 200 bar, 4 = 200 bar + ZÜ (ca. 12 min); Zusatz 5 Kondensator, 6 Warum steigt η, 7 Vorwärmung, 8 Grenzen, 9 Aussage. Die folgenden Punkte nennen noch die alte Nummerierung.
- **Gemeinsam (A und B), Aufgaben 1–3** (alt): 1. Fünf Maßnahmen in E1 einzeln testen, Tabelle (Maßnahme | Veränderung im T-s-Diagramm | q_zu | |w_t| | η | x₂; Zeile Ausgangsprozess vorgegeben: 3364 / 1442 kJ/kg, 42,9 %, 0,79). 2. Erklären, warum jede Maßnahme η erhöht (Temperatur der Wärmezu-/-abfuhr), besonders Vorwärmung (|w_t| kleiner, η größer). 3. Alle Maßnahmen ein (η = 52,2 %, x₂ = 0,88), dann ZÜ aus; erläutern, warum hoher Druck nur mit ZÜ sinnvoll ist.
- **Blatt A**: Infokasten (AB 7: q_zu ≈ 135 Kästchen, |w_t| ≈ 58 Kästchen, η = 42,9 %). 4. Kondensator 0,02 bar: Zusatzflächen in M 1 färben, Kästchen schätzen (Δ|w_t| ≈ 3,9, Δq_zu ≈ 2,6), η_neu = 44,9 %. 5. ZÜ: q_ZÜ ≈ 22,4 und Δ|q_ab| ≈ 9,9 Kästchen, η = 44,7 %. Zusatz 6: Grenzen der fünf Maßnahmen. Zusatz 7: Aussage „ZÜ lohnt sich vor allem wegen der Dampfnässe …“. Material: M 1 T-s-Diagramm Kondensator 0,02 bar, M 2 T-s-Diagramm mit ZÜ bei 20 bar (Bilder in der Seite eingebettet; Lösungsbilder in der Lösungsseite).
- **Blatt B** (seit 11.12. abends): Werte nur noch aus der **vereinfachten Dampftafel** ablesen, kein x-Rechnen mehr. 4. Kondensator 0,02 bar: h₂ = 1962,0, h₃ = 73,4, |w_t| = 1540,0, q_zu = 3428,6 kJ/kg, η = 44,9 %. 5. 200 bar: h₁ = 3396,2, h₂ = 1931,9 kJ/kg, η = 44,9 %, x₂ = 0,74 bewerten. 6. 200 bar + ZÜ (Formeln im Aufgabentext): h_A = 2798,3, h_B = 3579,5, h₂ = 2308,2, |w_t| = 1869,2, q_zu = 4039,7 kJ/kg, η = 46,3 %. Zusatz 7: Vorwärmung (Formeln im Text; m = 0,194, |w_t| = 1313,2 kJ/kg, η = 45,9 %). Zusatz 8: Grenzen (a–e, s. u.). Zusatz 9: Aussage ZÜ. Material: M 1 vereinfachte Dampftafel (Tabelle 1 h für p = 20/100/200 bar × T = 500/550/600 °C; Tabelle 2 siedendes Wasser 0,02/0,05/5 bar; Tabelle 3 Dampf nach der idealen Turbine, acht Zeilen Eintritt → Austritt mit h und x), M 2 T-s-Diagramm 200 bar mit ZÜ.
- **Blatt A Zusatz 6 / Blatt B Zusatz 8 „Grenzen“** (ersetzt E3): a) sehr hoher Frischdampfdruck, b) sehr hohe Frischdampftemperatur, c) Kondensatordruck nicht beliebig senkbar, d) Dampfnässe am Turbinenende und Abhilfe, e) Grenzen für viele ZÜ/Vorwärmer.
- **Blatt A digital:** In Aufgabe 4 und 5 werden die Kästchen jetzt direkt auf M 1/M 2 angetippt (statt Zeichenfläche); die Summen landen in den Eingabefeldern. Papierfassung unverändert (Flächen färben, zählen).
- **Bitte prüfen** (nicht aus AB 3, M 3, sondern aus einer Dampftafel ergänzt): 200 bar/823 K (h = 3396,2, s = 6,3390), 100 bar/873 K (3625,8; 6,9045), 5 bar Sättigung (T = 424,98 K, h′ = 640,1, h″ = 2748,1, s′ = 1,8604, s″ = 6,8207), 20 bar/823 K linear interpoliert (3579,5; 7,5690). Mit Anhang A1 vergleichen; bei Abweichungen Website-Werte (Tabelle in `ab8b_aufgaben.html` M 1, Prüfwerte, E1) anpassen lassen.
- **Erklärungen** (für 08 gibt es keine Erklärungs-docx; PDF `08_…_Erklaerungen.pdf` neu erzeugen; Stand 11.12. abends): E1 „Maßnahmen im T-s-Diagramm“ (ein Einleitungssatz, ohne Vorzeichen-Hinweis; interaktiv: fünf Maßnahmen, T-Achse bis 1400 K, Blockschaltbild oben links, Werte oben rechts, zwei Sätze Erklärung über dem Diagramm). E2 „Rückblick: Wirkungsgrad berechnen“: nur η = |w_t| / q_zu; Weg A Kästchen zählen (interaktiv anklickbar, wie im T-s-Trainer); Weg B: |w_t| = h₁ − h₂, q_zu = h₁ − h₃, Tafel-Finder (p und T wählen → h), Hinweis auf die vereinfachte Tafel (kein Rechenbeispiel mehr). Blockschaltbild in E1: Turbinen oben links rein, unten rechts raus; Punkt 4 zwischen Pumpe und Dampferzeuger. **E3 entfällt** (Inhalt jetzt Zusatzaufgabe „Grenzen“). Die alten Werte h₂ = 2051,9 / η = 43,1 % waren falsch, richtig: 2060,2 / 42,9 %.
- Aufgabenblätter A und B, Zeile vor Aufgabe 1: „Bearbeiten Sie die Aufgaben gemeinsam. Nutzen Sie zwei iPads: eins für die Erklärungen, eins zum Eintragen.“ Namensfeld: nur „Name“ (kein „Partner:in“).
- PDF-Links: „⬇ PDF A + M“ auf Blatt B soll auf die PDF von Blatt B zeigen (bisher alte PDF, eine PDF B gibt es noch nicht).
- Verlaufsplan AB 8, Hilfekarten, Lösungszettel und Lösungsdatei an die neue Struktur anpassen.
- Erledigt: Der alte Verweis auf `ab7b_aufgaben.html#m2` ist weg. `ab7a_/ab7b_aufgaben.html` können jetzt ins Archiv.
- Hinweis: Der T-s-Trainer (Schritt 9) nennt für unser Kraftwerk noch η = 43,1 % (richtig 42,9 %) und rechnet die Maßnahmen 1–3 mit Kraftwerk B (0,02 bar / 50 bar / 600 °C). Nur online; bei Gelegenheit an AB 8 angleichen.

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
- T-s-Trainer Schritt 9: 43,1 % → 42,9 %.
