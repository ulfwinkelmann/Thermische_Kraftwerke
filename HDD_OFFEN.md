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
- `06_…_Erklaerungen.docx` (05.12.): kein Hinweis „Die Diagramme können Sie selbst bewegen“ (nur online).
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

### Alle ABs: keine Lese-Anweisungen mehr (05.12.2026)
- Alle Aufgaben-docx `01_…` bis `13_…` (auch `07a`/`07b`): Abschnitt „Allein: Erklärungen lesen (ca. X min)“ + „Lesen Sie E… Machen Sie sich Stichpunkte …“ entfernt; Lesehinweis/QR-Kasten „Zuerst allein lesen“ entfernt. Unter „Zu zweit: …“ nur noch „Bearbeiten Sie die Aufgaben gemeinsam.“ (ohne „Klären Sie zuerst gegenseitig Ihre offenen Fragen.“). AB 11 („Allein: Ihre Expertenerklärung“) bleibt.
- Alle Erklärungs-docx/PDFs: Satz „Allein lesen: Machen Sie sich Stichpunkte und notieren Sie ggf. Fragen.“ entfernt („Die Diagramme können Sie selbst bewegen.“ bleibt online).
- Verlaufspläne: Phase „Allein: Erklärungen lesen“ entfällt (Ulf gibt das ab jetzt selbst vor).

### AB 6 (05.12.2026)
- `06_Unser_Kraftwerk_im_T-s-Diagramm.docx`
  - Aufgabe 2: „Zeichnen Sie den Clausius-Rankine-Prozess mit den Werten aus der Tabelle in M 1 rot in das Arbeitsdiagramm (M 2) ein. Beschriften Sie die Punkte 1–4.“ (ohne Verweis auf E1).
  - Aufgabe 3: nur „Lesen Sie den Dampfgehalt x₂ am Turbinenende im Diagramm ab.“ (kein Vergleich mit AB 3, keine Beurteilung der Nässe).
  - Aufgabe 1: Satz „Die Linienverläufe kennen Sie aus AB 5.“ entfernt.
  - Aufgabe 5: „20 bar und 723,15 K“ statt „450 °C“.
  - M 1: Tabelle nur noch Punkt | p in bar | T in K (1: 100 / 823,15; 2: 0,05 / 306,02; 3: 0,05 / 306,02; 4: 100 / ≈ 306,2). Spalten s und Bereich, Zeile „Sättigungswerte …“ und „Grenze am Turbinenende: x ≥ 0,88 …“ entfernt.
- Lösungsdatei/Lösungszettel, Verlaufsplan AB 6: Aufgabe 3 ohne Vergleich und Nässe-Beurteilung. (Online-Lösungsseite `ab6_loesungen.html` noch unverändert, verschlüsselt.)

### AB 7 (05.12.2026)
- `07a_…docx` und `07b_…docx`: Aufgabe 2 ohne Satz „Zählen Sie dabei nach der Zählregel in E2.“
  - Zusatzaufgaben getauscht: neue 4 = h-s-Diagramm (Entspannung 1 → 2, |w_t| = h₁ − h₂; letzter Satz jetzt „Vergleichen Sie mit Ihrem Ergebnis aus der Kästchenzählung in Aufgabe 3.“ statt Kontrollwert in M 3), neue 5 = T_m, η ≈ 1 − T_ab/T_m und Carnot-Vergleich.
- Lösungsdatei/Lösungszettel, Verlaufsplan AB 7: Zusatzaufgaben 4 und 5 tauschen. (Online-Lösungsseite `ab7_loesungen.html` noch alte Reihenfolge, verschlüsselt.)

### Material nur für Zusatzaufgaben markiert (05.12.2026)
- `04_…docx`: Material getauscht: M 1 = „Unser Beispielkraftwerk“ (ohne „(Werte aus AB 3)“), M 2 = „Zusatz · M 2: Energieflussbild unseres Kraftwerks“ am Ende. Verweise: Einleitung „… Werten unseres Beispielkraftwerks (Tabelle in M 1)“, Aufgaben 2 und 4 „M 1“, Zusatzaufgabe „Energieflussbild in M 2“. Aufgabe 1: „Füllen Sie die Tabelle für die vier Bauteile aus: …“ (ohne „(Blockschaltbild: AB 3, M 2)“). M 1 Tabelle: T bei Punkt 2 und 3 = 306,02 K, Punkt 4 ≈ 306,2 K. Lösungen: 306,05 → 306,02 (Δs Kondensator, η_C unverändert 62,8 %). Angehängte Seite „AB 3, M 2“ (Blockschaltbild) im PDF prüfen: wird nicht mehr verwiesen.
- `07a_…docx`/`07b_…docx`: „Zusatz · M 2: h-s-Diagramm für Wasserdampf“, „Zusatz · M 3: Steckbrief Kraftwerk A/B“ (ohne „(nur für die Zusatzaufgaben)“).
- Alle anderen ABs: kein Material nur für Zusatzaufgaben (geprüft).

### Nur online (nichts auf der Festplatte nötig)
- AB 5 E2: Blockschaltbild im Glocken-Diagramm.
