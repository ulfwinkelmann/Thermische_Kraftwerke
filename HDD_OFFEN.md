# Offen für die Festplatte (Word, PDF, Verlaufspläne)

Diese Liste wird von den Website-Skills geführt und von `/website-update-hdd` abgearbeitet.
Seit Dez. 2026 werden Word-Dateien, PDFs und Verlaufspläne auf Ulfs Rechner **nur** mit `/website-update-hdd` angeglichen.
Die PDFs auf der Website (`erklaerungen/pdf/`) hinken bis dahin hinterher.

Letzter Abgleich mit der Festplatte: Commit `fc3d1b1` (vor dem 04.12.2026)

## Offen

### AB 6 (Commits 04.12.2026)
- `06_Unser_Kraftwerk_im_T-s-Diagramm.docx`
  - Lesehinweis: „Lesen Sie E1“ statt „E1–E3“, QR-Kasten „Erklärungen E1“.
  - „Zu zweit: Aufgaben 1–5“.
  - Aufgabe 1: Tabelle, Spalte „Verlauf im T-s-Diagramm“ mit genug Platz zum Ausfüllen.
  - Aufgabe 2: „Gehen Sie dabei wie in E1 vor …“ statt „in den fünf Schritten aus E2“.
  - Aufgabe 3: nur ablesen („Lesen Sie den Dampfgehalt x₂ am Turbinenende im Diagramm ab. Vergleichen Sie …“), keine Formel.
  - Bisherige Zusatzaufgabe 6 (älteres Kraftwerk) ist jetzt Aufgabe 5 (Hauptaufgabe), bisherige Aufgabe 5 (v″/v′) ist Zusatzaufgabe 6.
  - M 1: Zeile „Dampfgehalt: x = …“ ersetzt durch „Grenze am Turbinenende: x ≥ 0,88 (höchstens etwa 12 % Wasser, sonst tragen die Tröpfchen die Turbinenschaufeln ab)“.
  - M 2: neues Bild mit Blockschaltbild oben links (aus `ab6_aufgaben.html`, `<section id="m2">`).
- `06_…_Erklaerungen.docx`: nur noch E1 „Der Clausius-Rankine-Prozess im T-s-Diagramm“: Bild des fertigen Prozesses (mit Blockschaltbild) + Texte der sechs Schritte aus dem Diagramm (`kreislauf` in `ab6.html`); E2-Text und E3 weg.
- Lösungsdatei/Lösungszettel, Hilfekarten, Verlaufsplan AB 6: Aufgabennummern 5/6 tauschen, Aufgabe 3 ohne Rechnung.

### AB 7 (Commits 04.12.2026)
- `07a_…docx` und `07b_…docx`
  - Aufgabe 4 („Zu viert“) samt Überschrift entfernt; Zusatzaufgaben jetzt 4 und 5.
  - Material: M 1 = T-s-Diagramm, M 2 = h-s-Diagramm, M 3 = Steckbrief „(nur für die Zusatzaufgaben)“ als letztes; alle Verweise angepasst.
  - Lesehinweis ohne „Lesen Sie außerdem den Steckbrief …“.
  - Aufgabe 3: Satz „Prüfen Sie Ihre Ergebnisse … Kontrollwerten im Steckbrief“ und Tabellenspalte „Kontrolle“ entfernt.
- `07_…_Erklaerungen.docx`
  - E1: Einleitungssatz + „Der Wirkungsgrad gibt an, welcher Anteil der zugeführten Wärme als technische Arbeit genutzt wird: η = |w_t| / q_zu*“; Bild der drei Flächen mit Blockschaltbild und je ein Stichpunkt zu q_zu, |q_ab|, |w_t|. Alte Stichpunkte weg.
  - E2: „1 Kästchen = 25 kJ/kg“ über dem Bild; nur noch drei Hinweise (ganze Kästchen, angeschnittene ¼/½/¾, ~10 % Abweichung).
  - Box „* Achtung Vorzeichen“ ans Ende (ohne „aus AB 4“).
- Lösungsdatei, Verlaufsplan AB 7: Phase „Zu viert“ weg (Vergleich an der Tafel), Zusatz 4/5, Material-Nummern.

### Erklärungen ohne Verweise auf frühere ABs (Commit 74ad9a4)
- `08_…_Erklaerungen.pdf` bis `13_…_Erklaerungen.pdf` (keine docx): Verweise wie „Aus AB 9 kennen Sie“, „(AB 4)“ wurden auf der Website gestrichen (AB 8, 9, 10, 12, 13). PDFs neu erzeugen.

### Nur online (nichts auf der Festplatte nötig)
- AB 5 E2: Blockschaltbild im Glocken-Diagramm.
