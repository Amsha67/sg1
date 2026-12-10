## Diagramme de Gantt visuel

```mermaid
gantt
    title Planning prévisionnel — Projet SMECTA
    dateFormat YYYY-MM-DD

    section Lancement
    TP 0 — Lancement           :tp0, 2026-11-19, 1d

    section Sprint 1 — Une quête jouable
    Qualité (Backlog & MCD)    :s1q, 2026-11-26, 14d
    Back (API Planètes/Quêtes) :s1b, after s1q, 28d
    Front (Déplacement & PNJ)  :s1f, 2026-11-26, 42d
    Recette Sprint 1           :crit, s1r, after s1b, 7d

    section Sprints 2 à 5
    Sprint 2 — Comptes         :s2, 2027-01-14, 28d
    Sprint 3 — Admin & En ligne:s3, after s2, 28d
    Sprint 4 — Monde complet   :s4, after s3, 21d
    Sprint 5 — Boss & v1.0     :s5, after s4, 21d
```
