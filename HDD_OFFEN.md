# Offen für die Festplatte (Word, PDF, Verlaufspläne)

Diese Liste wird vom Skill `/website` geführt und – wenn ein Blatt fertig ist und Ulf zustimmt – auch von `/website` abgearbeitet (Abschnitt C).
Seit 14.12.2026 werden HTML-Seite und PDF auf der Website immer zusammen geändert; Word-Dateien, Lösungsdateien, Hilfekarten und Verlaufspläne auf Ulfs Rechner nur auf Nachfrage mit `/website`.
Die PDFs auf der Website (`erklaerungen/pdf/`) hinken bis dahin hinterher.

Letzter Abgleich mit der Festplatte: 12.12.2026 (AB 8 neu: `08_…_A.docx/.pdf` und `08_…_B.docx/.pdf` ersetzen `08_Mehr_Strom_aus_derselben_Kohle.docx/.pdf` (alte Fassung in `_archive/2026-12-12_vor_HDD-Update_AB8`); Hilfekarten und Lösungen neu; Erklärungen jetzt als Papierfassung wie AB 7: neue `08_…_Erklaerungen.docx` (E1 mit sechs Diagrammen + Text, E2 Flächen/Tafel), PDF daraus; PDF-Links auf A/B umgestellt. Vorher: 09.12.2026 Word-Update AB 7)

## Digital offen (Eingabebereich der Aufgabenseiten)

Ausnahme AB 8 (11.12.2026, von Ulf freigegeben): Eingabebereich, Prüfdaten und Speicher für Blatt A (`tk-ab8av1`) und Blatt B (`tk-ab8bv1`) neu gebaut; nichts offen.
Ausnahme AB 8 (14.12.2026, von Ulf freigegeben): Aufgaben 4/5 getauscht – Eingabebereich, Prüfdaten `SOL` (f, ml, mi) und Speicher-Schlüssel neu (`tk-ab8av4`, `tk-ab8av4-zk`, `tk-ab8bv3`); nichts offen.

Seit 06.12.2026 ändert kein Skill den digitalen Eingabebereich (Kästen „Ihre Bearbeitung“, Prüfdaten `SOL`, Speicher-Schlüssel). Was dort deshalb nicht mehr zur Aufgabenstellung passt, hier notieren (AB, Aufgabe, was fehlt):

- AB 7, Aufgabe 5 ist seit 07.12.2026 Zusatzaufgabe (Text und Überschrift auf der Website angepasst). Im Eingabebereich hat der Kasten zu Aufgabe 5 noch nicht die Klasse `za`, und die Prüfdaten `SOL` behandeln Aufgabe 5 evtl. noch als Pflichtaufgabe (Punktzählung, „Fertig?“).
- AB 9, Aufgabe 4 (12.12.2026): Text fragt jetzt zusätzlich „Nennen Sie Verluste, die im idealen Kreisprozess fehlen …“ (Verweis E3). Die eingebettete Musterlösung `SOL.ml[4]` nennt noch nicht: Turbine nicht isentrop (Gütegrad 85–90 %), Arbeit der Speisepumpe, Rohrleitungsverluste, Zahlen (Kessel 90–94 %, Generator 98–99 %, Eigenbedarf 5–8 %) und die andere Bezugsgröße (Wärme im Dampf statt Energie in der Kohle). Bei Freigabe ergänzen.
- AB 9, Aufgaben 7–10 (14.12.2026, neu, Ulf wählt noch aus): nur Aufgabentext (`<!--NEU9:START-->…<!--NEU9:END-->` in `ab9_aufgaben.html`), ohne `.tseg`, ohne Eingabekasten, ohne Prüfwerte in `SOL`. Nach Ulfs Auswahl: übernommene Aufgaben in `.tseg` mit Eingabebereich (z. B. η, P_zu, ṁ, Masse, Wagen), `SOL.f`/`ml` ergänzen, nicht gewählte löschen, ggf. umnummerieren.

## Offen

### AB 1–9 – Zeitangaben entfernt (14.12.2026)
In den Überschriften der Aufgabenblöcke steht keine Zeit mehr (z. B. „Zu zweit: Aufgaben 1–4“ statt „… (ca. 25 min)“). Website: alle Aufgabenseiten AB 1–9 inkl. AB 8 A/B. PDFs auf der Website **neu für AB 1–6 und 9** (aus Arbeitskopien der docx, sonst unverändert); AB 7 hatte im PDF schon keine Zeit.
- **Word auf der Festplatte:** in `01_…` (30 min), `02_…` (28), `03_…` (24), `04_…` (25), `05_…` (25), `06_…` (26), `09_…` (25) jeweils „ (ca. N min)“ in der Blocküberschrift löschen.
- **AB 8 A/B:** `08_…_A.docx` und `08_…_B.docx` sind noch auf altem Stand (siehe Punkte zu AB 8 oben); die PDFs `08_…_A.pdf`/`08_…_B.pdf` auf der Website zeigen deshalb **noch** „(ca. 15 min)“ zweimal. Beim Angleichen von AB 8 beide Zeitangaben („Zu zweit: Aufgaben 1–2“, „Blatt A/B: Aufgaben 3–5“) weglassen und PDFs neu erzeugen.
- Verlaufspläne behalten ihre Zeiten (dort gehören sie hin).

### AB 9 – neue Aufgaben 7–10 zur Auswahl (14.12.2026, Website und PDF `09_…pdf` schon angepasst)
Neuer Block nach Zusatz 6: „Aufgaben 7–10: Wirkungsgrad und Kohlebedarf eines Kraftwerks (neu, zur Auswahl)“. Ulf wählt aus; danach Nummern/Überschriften anpassen. Das PDF auf der Website (4 Seiten) wurde aus einer Arbeitskopie der docx erzeugt und enthält auch den neuen Wortlaut von Aufgabe 4 (Punkt vom 12.12.2026); die docx auf der Festplatte ist noch alt.
- **`09_Vom_Brennstoff_zur_Steckdose.docx`:** Block mit 7–10 wie auf der Website (Wortlaut 1:1 aus `ab9_aufgaben.html`, Teilaufgaben a)–d) als eigene eingerückte Absätze).
  - 7 Neurath F (BoA 2): Kette η_Kessel 0,92 · η_th 0,47 · η_TG 0,98, Eigenbedarf 6 %, 1100 MW brutto; η, P_zu, Sankey (100 % ≙ 10 cm), ṁ bei H_u = 9 MJ/kg.
  - 8 Datteln 4: 1050 MW netto, η_netto 45 %, H_u 25 MJ/kg; P_zu, ṁ, Kohle/Tag, Güterwagen (60 t), Kohlezüge (40 Wagen).
  - 9 Datteln 4 mit Fahrplan (16 h Volllast 45 %, 8 h Teillast 525 MW mit 42 %): Energie, Kohle, Wagen, η über den Tag, Auslastung, Vergleich.
  - 10 Duisburg-Walsum 10 (725 MW netto): 1,4 Mio. t Kohle, 4,5 TWh brutto, 4,2 TWh netto; η_brutto/netto, Eigenbedarf, Volllaststunden, Auslastung, Wagen/Jahr und /Tag.
- **Lösungsdatei AB 9** (und spätere Lösungsseite `ab9_loesungen.html`, gibt es noch nicht): Ergebnisse
  - 7: η_brutto = 0,92·0,47·0,98 = 0,4238 ≈ 42,4 %; η_netto = 0,4238·0,94 ≈ 39,8 %; P_zu = 1100 MW/0,4238 ≈ 2596 MW; Eigenbedarf 66 MW; netto 1034 MW. Sankey: Kesselverlust (Abgas) 8,0 % (0,8 cm) → Dampf 92,0 % (9,2 cm) → Abwärme Kondensator 48,8 % (4,9 cm), mechanisch 43,2 % (4,3 cm) → Verlust Turbine/Generator 0,9 % (0,1 cm), brutto 42,4 % (4,2 cm) → Eigenbedarf 2,5 % (0,3 cm), netto 39,8 % (4,0 cm). ṁ = 2596/9 ≈ 288 kg/s ≈ 1038 t/h.
  - 8: P_zu = 1050/0,45 ≈ 2333 MW; ṁ ≈ 93,3 kg/s = 336 t/h; 336 t/h · 24 h = 8064 t; 8064/60 = 134,4 → 135 Wagen (aufrunden, sonst fehlt Kohle); 135/40 = 3,4 → 4 Züge (oder 3 volle Züge + 15 Wagen).
  - 9: E_Voll = 1050 MW · 16 h = 16 800 MWh, E_Teil = 525 MW · 8 h = 4200 MWh, E = 21 000 MWh; E_zu,Voll = 16 800/0,45 ≈ 37 333 MWh → 5376 t; E_zu,Teil = 4200/0,42 = 10 000 MWh → 1440 t; zusammen 47 333 MWh, 6816 t, 113,6 → 114 Wagen; η_Tag = 21 000/47 333 ≈ 44,4 %; Auslastung 21 000/25 200 ≈ 83,3 %; mit 45 % nur 46 667 MWh → 6720 t, also 96 t (≈ 1,6 Wagen, +1,4 %) mehr wegen Teillast.
  - 10: E_zu = 1,4·10⁹ kg · 25 MJ/kg = 3,5·10¹⁰ MJ ≈ 9,72 TWh; η_brutto = 4,5/9,72 ≈ 46,3 %; η_netto = 4,2/9,72 ≈ 43,2 %; Eigenbedarf 0,3 TWh = 6,7 % der Bruttoerzeugung; Volllaststunden 4,2·10⁶ MWh/725 MW ≈ 5793 h; Auslastung ≈ 66 %; Gründe z. B. Vorrang Wind/PV, Revision/Wartung, Teillast nachts und am Wochenende, hohe CO₂-Preise; 1,4·10⁶ t/60 t ≈ 23 333 Wagen, ≈ 64 Wagen pro Tag.
- **Hilfekarten AB 9:** ggf. für die gewählten Aufgaben ergänzen (z. B. Rechenweg P_zu → ṁ → Masse → Wagen; MWh ↔ MJ).
- **Verlaufsplan AB 9:** nach Ulfs Auswahl Aufgaben/Zeiten nachtragen.

### AB 8 – Reihenfolge Aufgaben 3–5 (14.12.2026, Website und PDFs A/B schon angepasst)
Auf beiden Blättern werden jetzt dieselben drei Zustände untersucht, A mit Flächen, B mit der Dampftafel. PDFs `08_…_A.pdf` und `08_…_B.pdf` auf der Website sind neu (aus Arbeitskopien der docx erzeugt, enthalten auch alle älteren Punkte zu A/B unten); die docx auf der Festplatte sind noch alt.
- **`08_…_A.docx` und `08_…_B.docx`:** Überschrift „Blatt A/B: Aufgaben 3–5 (ca. 15 min)“; 3 = 200 bar (wie bisher), **4 = Kondensatordruck 0,02 bar** (bisher Zusatz 5, jetzt Pflicht), **5 = 200 bar mit Zwischenüberhitzung** (bisher 4); „Zusatzaufgaben“ erst ab 6 (A: 6–8, B: 6–9, Nummern unverändert).
- **A und B, Aufgabe 4 (Kondensator):** letzten Satz „Vergleichen Sie mit E1.“ streichen (Website und PDFs A/B schon ohne).
- **Nur A:** Material neu nummeriert: M 1 = 200 bar, **M 2 = Kondensator 0,02 bar**, **M 3 = 200 bar mit ZÜ** (Titel auch im Bild geändert; Bilder in `erklaerungen/ab8_aufgaben.html` `#m2`/`#m3`). Aufgabe 4 verweist auf M 2, Aufgabe 5 auf M 3.
- **`08_…_Loesungen.docx/.pdf`:** in A und B Abschnitte tauschen: „Aufgabe 4: Kondensatordruck 0,02 bar“, „Aufgabe 5: 200 bar mit Zwischenüberhitzung“; in A die Musterlösungsbilder mit Titel „Lösung M 2“ (Kondensator) bzw. „Lösung M 3“ (ZÜ) wie auf der Lösungsseite.
- **`08_…_Hilfekarten.docx/.pdf`:** Nummern der Karten zu A4/A5 bzw. Zusatz 5 angleichen.
- **Verlaufsplan AB 8:** Arbeitsphase Blatt A/B jetzt Aufgaben 3–5, ca. 15 min statt 12 min.

### AB 8 – falscher Dokumenttitel in den Erklärungen (14.12.2026)
- **`08_Mehr_Strom_aus_derselben_Kohle_Erklaerungen.docx`:** Datei → Eigenschaften → Titel steht noch auf „AB 7 · Erklärungen (Papierfassung)“ (aus der Vorlage AB 7 übernommen). Ändern in „AB 8 · Erklärungen (Papierfassung)“, damit ein neu erzeugtes PDF nicht wieder „AB 7“ im Browser-Tab zeigt. Das PDF auf der Website ist schon korrigiert (14.12.2026, nur Titel geändert).

### AB 9 – Änderungen vom 12.12.2026 (Website, Commit „AB 9: Verluste des realen Kreisprozesses in E3“)
- **Erklärungen E3 „Verluste nacheinander“** (`ab9.html`; Papier-/PDF-Fassung der Erklärungen, falls vorhanden, z. B. `09_…_Erklaerungen.pdf`, entsprechend):
  - Kessel: „… Nur etwa 90–94 % der Brennstoffenergie kommen im Dampf an (η_Kessel).“
  - Kreisprozess: Zusatz „Im realen Kreisprozess kommen Verluste dazu, die das ideale T-s-Diagramm aus AB 7 und AB 8 nicht zeigt:“ mit drei Unterpunkten – Turbine (entspannt nicht senkrecht/isentrop, Reibung und Verwirbelung, Gütegrad 85–90 %, gut ein Zehntel von |w_t| fehlt), Speisepumpe (braucht Arbeit, im idealen Prozess weggelassen; bei 100 bar wenig, bei 200–300 bar 1–2 Prozentpunkte), Rohrleitungen (Druck- und Wärmeverluste).
  - Turbine und Generator: „Lagerreibung und elektrische Verluste im Generator (η_TG, Generator allein etwa 98–99 %).“
  - Eigenbedarf: „… etwa 5–8 % der Bruttoleistung: Kohlemühlen, Gebläse, Pumpen, Rauchgasreinigung und Kühlturm.“
  - Neuer Kasten „Andere Bezugsgröße“: η_th = |w_t|/q_zu (Wärme, die im Dampf ankommt) vs. η_netto = P_el,netto/P_zu (Energie in der Kohle); Kessel, Generator, Eigenbedarf liegen dazwischen; reales Kraftwerk mit unseren Daten (100 bar, 550 °C, ohne ZÜ, ideal ≈ 43 %) nur etwa 32–35 % netto.
  - Symboltabelle: η_th = „thermischer Wirkungsgrad des realen Kreisprozesses (mit Turbinen-, Pumpen- und Rohrleitungsverlusten)“, η_TG = „… (mechanische und elektrische Verluste)“.
- **`09_Vom_Brennstoff_zur_Steckdose.docx`, Aufgabe 4:** neuer Wortlaut „Unser ideales Beispielkraftwerk erreicht im Kreisprozess η = 43,1 % (AB 4). Nennen Sie Verluste, die im idealen Kreisprozess fehlen, und begründen Sie, warum der Nettowirkungsgrad eines realen Kraftwerks nicht direkt mit diesem Wert vergleichbar ist (E3).“ Lösungsdatei AB 9 (falls vorhanden) zu Aufgabe 4 um dieselben Punkte ergänzen.

### AB 8 – Änderungen vom 12.12.2026 (Website, Commit „AB 8: Blatt A rechnet 3/4 wie Blatt B“)
- **Stand 14.12.2026:** `08_…_A.pdf` und `08_…_B.pdf` auf der Website enthalten diese Punkte schon; docx, Lösungen und Hilfekarten auf der Festplatte noch alt.
- **`08_…_A.docx` und `08_…_B.docx`, Aufgabe 2:** letzten Satz streichen („Hinweis: Der Dampfgehalt x₂ am Turbinenende sollte nicht unter etwa 0,88 sinken, sonst tragen Wassertröpfchen die letzten Turbinenschaufeln ab.“).
- **`08_…_B.docx`, Aufgabe 3:** letzten Satz streichen („Hinweis: x₂ sollte nicht unter etwa 0,88 sinken.“).
- **`08_…_A.docx`, Aufgaben 3–4 neu** (Blatt A rechnet jetzt dieselben Fälle wie Blatt B, nur mit Kästchen statt Enthalpien; Überschrift „Blatt A: Aufgaben 3–4 (ca. 12 min)“):
  - Infokasten: „Werte aus AB 7 (unser Kraftwerk, 100 bar, 550 °C, 0,05 bar): q_zu ≈ 135 Kästchen ≙ 3364 kJ/kg, |w_t| ≈ 58 Kästchen ≙ 1442 kJ/kg, η = 42,9 %. 1 Kästchen ≙ 25 kJ/kg.“
  - 3. Frischdampfdruck 200 bar (550 °C, Kondensation bei 0,05 bar, M 1): a) Markieren Sie in M 1 die technische Arbeit |w_t| (Fläche, die der Kreisprozess umschließt) und die abgeführte Wärme |q_ab| (Rechteck unter 2 → 3 bis 0 K). b) Bestimmen Sie beide Flächen in Kästchen. Berechnen Sie q_zu = |w_t| + |q_ab| und η. Bewerten Sie den Dampfgehalt x₂ am Turbinenende (M 1).
  - 4. Frischdampfdruck 200 bar **mit Zwischenüberhitzung** (M 2): Nach der HD-Turbine (A, 20 bar) wird der Dampf auf 550 °C erhitzt (B) und dann bis 0,05 bar entspannt (2). a) Markieren Sie in M 2 die zusätzlich zugeführte Wärme q_ZÜ (Fläche unter A → B bis 0 K) und die zusätzlich abgeführte Wärme Δ|q_ab| (Rechteck unter der Strecke von „2 ohne ZÜ“ bis 2, bis 0 K). b) Bestimmen Sie beide Flächen in Kästchen. Berechnen Sie mit Ihren Werten aus Aufgabe 3 |w_t| = |w_t|,A3 + q_ZÜ − Δ|q_ab|, q_zu = q_zu,A3 + q_ZÜ und η. Vergleichen Sie η und x₂ mit Aufgabe 3.
  - Die alte Aufgabe 3 (Zwischenüberhitzung bei 100 bar) entfällt. Zusatzaufgaben umnummeriert: 4 → **5** (Kondensator 0,02 bar, jetzt mit M 3), 5 → 6, 6 → 7, 7 → 8 (damit Zusatz 5 auf A und B dasselbe ist).
  - Material: **M 1 neu** „Unser Kraftwerk mit 200 bar Frischdampfdruck“ (Bildunterschrift: „Frischdampf 200 bar, 823 K, Kondensation bei 0,05 bar. Am Turbinenende (Punkt 2): x₂ = 0,74. 1 Kästchen = …“); **M 2** = dasselbe Bild wie M 2 auf Blatt B („200 bar mit Zwischenüberhitzung bei 20 bar“, Unterschrift mit „x₂ = 0,90“); **M 3** = altes M 2 (Kondensator 0,02 bar), nur Titel im Bild „M 3“. Das alte M 1 (ZÜ bei 100 bar) entfällt. Die Bilder stecken als PNG in `erklaerungen/ab8_aufgaben.html` (Abschnitte `#m1`–`#m3`) und lassen sich dort herausziehen.
- **`08_…_Loesungen.docx/.pdf`, Teil Blatt A:** Aufgabe 3 und 4 neu wie auf der Lösungsseite (3: |w_t| ≈ 58,6 K., |q_ab| ≈ 71,8 K., q_zu ≈ 130,4 K., η = 44,9 %, x₂ = 0,74 zu nass; 4: q_ZÜ ≈ 31,2 K., Δ|q_ab| ≈ 15,1 K., |w_t| ≈ 74,7 K., q_zu ≈ 161,6 K., η = 46,3 %, x₂ = 0,90), mit neuen Musterlösungsbildern; Zusatz 4–7 → 5–8. Blatt B: nur die zwei gestrichenen Hinweise betreffen die Aufgabentexte, Lösungen unverändert.
- **Hilfekarten AB 8 Blatt A** (falls vorhanden): auf die neuen Aufgaben 3/4 (200 bar ohne/mit ZÜ) prüfen und anpassen.
- Digital: Blatt A Eingabebereich, Prüfwerte und Musterlösungsbilder für 3–5 neu gebaut (von Ulf für AB 8 freigegeben, 12.12.2026), neue Speicher-Schlüssel `tk-ab8av3` / `tk-ab8av3-zk` (Fotos `ab8a3-…`). Nichts offen.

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
- Neu (12.12.2026): Zusatzmaterial aus dem Kraftwerks-Baukasten (Claude-Artefakt „Kraftwerks-Baukasten“, Stand 30.10.2026), im hellen Layout der Website. Die Stufen Leicht/Mittel/Schwer gibt es nicht mehr: Man startet ohne Hilfen und schaltet unter dem Schaltbild „Bauhilfen“ zu (A Funktionen zeigen, B Auswahl eingrenzen, C genaue Rückmeldung; jede zählt einmal wie ein Fehlversuch); dazu wie bisher drei Hilfekarten je leerem Feld.
  - `erklaerungen/kraftwerk_bauen.html` (Vorschau `kraftwerk_bauen.jpg`): nur Schritt 1 (Kohlekraftwerk bauen + 13 Fragen zu den Anlagenteilen), ohne Anmeldung und Erfolge (Speicher `kraftwerk-bauen.stand`). Steht in `zusatz.html` (Kapitel 1, `#z-bauen`), in der Übersicht (Kapitel 6) und im Zusatz-Kasten der Erklärseiten AB 1 (neu) und AB 2.
  - `erklaerungen/kraftwerk_betreiben.html` (Vorschau `kraftwerk_betreiben.jpg`): nur Schritt 2 (Kohlekraftwerk fertig gebaut, Regler, Kennwerte, Diagramme, Vergleich fixieren) **ohne Arbeitsaufträge**, danach Abschlussfragen; ohne Anmeldung und Erfolge (Speicher `kraftwerk-betreiben.stand`). Steht in `zusatz.html` (Kapitel 4, `#z-betreiben`), in der Übersicht und als Zusatz-Kasten am Ende der Erklärseite AB 10. Kapitel 4 im Zusatzmaterial ist auf Ulfs Wunsch **ohne Sperre** schon sichtbar (kein `data-abs="9,10"` mehr).
  - `erklaerungen/kraftwerks_baukasten.html`: ganzer Baukasten (Bauen, Betreiben, Rechnen, Anmeldung, Erfolge) ohne Arbeitsaufträge – liegt online, ist aber nirgends verlinkt.
  - Kein „Spiel“ in sichtbaren Texten (Ulf, 12.12.2026): „vereinfachtes Modell“, „Arbeitsstand“, „Anmelden“.
  - Keine Word-/PDF-Fassung nötig; falls Ulf es in den Verlaufsplänen AB 1/2 bzw. AB 10 erwähnen möchte, dort nachtragen.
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
