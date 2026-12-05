# Offen für die Festplatte (Word, PDF, Verlaufspläne)

Diese Liste wird von den Website-Skills geführt und von `/website-update-hdd` abgearbeitet.
Seit Dez. 2026 werden Word-Dateien, PDFs und Verlaufspläne auf Ulfs Rechner **nur** mit `/website-update-hdd` angeglichen.
Die PDFs auf der Website (`erklaerungen/pdf/`) hinken bis dahin hinterher.

Letzter Abgleich mit der Festplatte: 05.12.2026, 16 Uhr (AB 7 nur noch eine Ausgabe, neues M 1, Erklärungen nach Ulfs Word-Fassung)

## Offen

### AB 7 neu aufgebaut: „Warum nicht Carnot?“ (05.12.2026, Ulfs Entscheidung)
- **Word `07_Technische_Arbeit_aus_dem_T-s-Diagramm.docx`:**
  - Lernziel: „Sie können die technische Arbeit und den Wirkungsgrad unseres Kraftwerks durch Auszählen von Flächen im T-s-Diagramm bestimmen und am Diagramm begründen, warum ein Dampfkraftwerk den Carnot-Wirkungsgrad nicht erreicht.“
  - Einleitung: „Carnot erlaubt zwischen 823 K und 306 K höchstens 62,8 %. Wie viel schafft unser Kraftwerk? Sie bestimmen technische Arbeit und Wirkungsgrad durch Zählen von Kästchen im T-s-Diagramm (M 1).“
  - „Zu zweit: Aufgaben 1–4 (ca. 25 min)“. A1, A2 unverändert. A3 endet mit: „… η darunter. Vergleichen Sie η mit den Schätzungen an der Tafel.“
  - **Neue A4:** „Der Carnot-Wirkungsgrad η_C = 1 − T₂ / T₁ (T₂: Temperatur im Kondensator, T₁: Temperatur des überhitzten Dampfes) gilt für einen Prozess, der die **gesamte** Wärme bei T₁ aufnimmt und bei T₂ abgibt. Im T-s-Diagramm ist das ein Rechteck. Zeichnen Sie nur die **Umrisse** dieses Rechtecks zwischen s₃ und s₁ lila gestrichelt in das Diagramm (M 1) – nicht ausmalen. Vergleichen Sie es mit der Fläche unseres Prozesses. Erklären Sie damit, warum unser Kraftwerk den Carnot-Wirkungsgrad nicht erreicht, obwohl es ohne Reibung und Wärmeverluste gerechnet ist.“
  - **Zusatz A5** (alte A4, neu formuliert): „Wie muss sich die vom Prozess umschlossene Fläche verändern, damit das Kraftwerk dem Carnot-Wirkungsgrad näher kommt? Nennen Sie Möglichkeiten und begründen Sie mit dem T-s-Diagramm.“
  - **Zusatz A6** = alte Zusatz 6 (Recherche), unverändert.
  - Gestrichen: alte A5 (älteres Kraftwerk), Zusatz 7 (η_C ablesen), Zusatz 8 (geht in A4 auf).
  - **M 1:** Blockschaltbild kleiner nach rechts unten (rechts neben q_ab, unter der Taulinien-Beschriftung), damit oben links Platz für das Carnot-Rechteck ist. Bild eingebettet in `erklaerungen/ab7_aufgaben.html`.
- **Lösungsdatei AB 7:** neu nach der Lösungsseite (A1–3 wie bisher + Vergleich mit Schätzung/AB 4; A4 mit Bild „Carnot-Rechteck, fehlende Fläche“ und dem Stolperstein „nur halb so gut?“ → 2/3; Zusatz 5 und 6).
- **Hilfekarte zu A4** (neu, als eigene Datei / Zusatzmaterial vorne): M 1 mit gestricheltem Carnot-Rechteck + Leitfragen (Bild in der Lösungsseite AB 7).
- **Verlaufsplan AB 7** (auch Obsidian): Einstieg per PPT 0–10 min: (1) η_C = 1 − T₂/T₁ = 1 − 306 K/823 K ≈ 62,8 %, Hinweis 2. Hauptsatz; (2) „Wie viel schafft unser Kraftwerk?“ – jede/r nennt einen Wert, Tafel; (3) Einblendung q_zu, |q_ab|, |w_t| rechts neben Carnot; (4) Sankey → η = |w_t| / q_zu; (5) Flächen aus AB 6 („Verhältnis der Flächen = Wirkungsgrad“, erst nach der Schätzrunde). 10–35 Erarbeitung A1–A4, 35–50 Präsentation, 50–62 Sicherung mit Stolperstein „nur halb so gut wie Carnot?“, 62–67 Ausblick A5 → AB 8. Erwartete Reaktion: Wenn sich jemand an 43 % aus AB 4 erinnert, an die Tafel schreiben – Widerspruch 62,8 % vs. 43 % sofort da, A1–A3 werden Bestätigung mit neuer Methode. Vollständig in der Lösungsseite AB 7.
- **Präsentation AB 7:** neuer Einstieg wie oben (Ulf baut die Folien bzw. sagt Bescheid, ob Claude sie anpassen soll).
- Alte Fassung, alte Lösungen und Entwurf liegen online im Archiv `archiv/` (nur Lehrkraft); auf der Festplatte alte docx nach `_archive/`.
- AB 8 verlinkt noch `ab7b_aufgaben.html#m2` (h-s-Diagramm, gibt es in AB 7 nicht mehr) – bei AB 8 klären.

### AB 7 M 1: Blockschaltbild im T-s-Diagramm (05.12.2026)
- Datei: `07_Technische_Arbeit_aus_dem_T-s-Diagramm.docx` (M 1) und Lösungsdatei zu AB 7 (Bild „Lösung: Flächen im T-s-Diagramm“).
- Zustandspunkte 1–4 im Blockschaltbild: weiß gefüllte Kreise, Ziffern fett und größer in Blau (vorher unlesbar, weil die Rohrlinie durch die Ziffer lief).
- Turbine: Dampf tritt **oben links** ein (Rohr 1 läuft bis über die linke obere Ecke), Austritt **unten rechts** zum Kondensator; Punkt 2 links neben dem Rohr, Punkt 4 rechts neben der Leitung (verdeckt sie nicht mehr).
- Neue Bilder liegen eingebettet in `erklaerungen/ab7_aufgaben.html` (M 1) und in der Lösungsseite AB 7.

### AB 7 Aufgabe 3: η unter die Tabelle (05.12.2026)
- Datei: `07_Technische_Arbeit_aus_dem_T-s-Diagramm.docx`, Aufgabe 3.
- Letzte Tabellenzeile „η = |w_t| / q_zu | – | …“ entfernt (sonst wirkt η der Spalte kJ/kg zugeordnet).
- Stattdessen unter der Tabelle: „**η = |w_t| / q_zu** = ____________ %“.
- Aufgabentext endet jetzt: „Tragen Sie Ihre Ergebnisse in die Tabelle ein, η darunter.“

### AB 7: Beschriftung „Taulinie x = 1“ (05.12.2026)
- Dateien: `07_Technische_Arbeit_aus_dem_T-s-Diagramm.docx` (M 1) und Lösungsdatei zu AB 7 (Bild „Lösung: Flächen im T-s-Diagramm“).
- Die schräge Beschriftung „Taulinie x = 1“ lag direkt auf der Taulinie und war kaum lesbar. Sie steht jetzt waagerecht rechts neben dem unteren Ende der Taulinie („Taulinie“ / „x = 1“, bei etwa s = 8,7 und T = 270 K).
- Neue Bilder liegen eingebettet in `erklaerungen/ab7_aufgaben.html` (M 1, Musterlösung A3) und in der Lösungsseite AB 7.

### Nur online (nichts auf der Festplatte nötig)
- AB 5/6/7 Erklärungen: Blockschaltbild in den interaktiven T-s-Diagrammen jetzt auch am Handy (schmale Diagramme: kleiner, ohne Bauteilnamen, nur Symbole und Punkte 1–4) (05.12.2026).
- AB 5 E2 (interaktive Glocke): Beschriftung „← Taulinie (x = 1)“ jetzt rechts neben der Taulinie statt links daran (05.12.2026).
- Archiv `archiv/` (05.12.2026): verschlüsselte Seiten, nur mit Lehrkraft-Login oder Lösungs-Passwort; enthält die alte AB-7-Fassung, die alten Lösungen und den Entwurf.
- AB 5 E2: Blockschaltbild im Glocken-Diagramm.
- AB 5/6/7 Erklärungen: Blockschaltbild in den interaktiven T-s-Diagrammen – Turbinenaustritt jetzt unten rechts (05.12.2026).
