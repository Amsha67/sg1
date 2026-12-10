# Modélisation des données et cas d'utilisation — Projet SMECTA

## 1. Modèle Conceptuel de Données (MCD)

### Liste des entités et attributs

- **Joueur** : `id`, `pseudo`, `email`, `mot_de_passe`, `xp`, `niveau`
- **Planete** : `id`, `nom`, `description`
- **Pnj** : `id`, `nom`, `x`, `y`
- **Quete** : `id`, `nom`, `description`, `recompense`
- **Exercice** : `id`, `type`, `nombre_questions`
- **Progression** : `id`, `statut` _(en_cours, terminee)_, `score`, `date_completion`

### Associations et cardinalités

- **Planete — Pnj** (`heberger`) : Une planète héberge `0,n` PNJ ; un PNJ appartient à `1,1` planète.
- **Pnj — Quete** (`proposer`) : Un PNJ propose `0,n` quêtes ; une quête est proposée par `1,1` PNJ.
- **Quete — Exercice** (`contenir`) : Une quête contient `1,n` exercices ; un exercice appartient à `1,1` quête.
- **Joueur — Progression — Quete** (`suivre`) : Un joueur suit `0,n` progressions ; une quête est suivie dans `0,n` progressions ; une progression relie `1,1` joueur et `1,1` quête.

### Schéma visuel (MCD)

```mermaid
erDiagram
    PLANETE ||--o{ PNJ : "heberge (1,1 - 0,n)"
    PNJ ||--o{ QUETE : "propose (1,1 - 0,n)"
    QUETE ||--|{ EXERCICE : "contient (1,1 - 1,n)"
    JOUEUR ||--o{ PROGRESSION : "effectue (1,1 - 0,n)"
    QUETE ||--o{ PROGRESSION : "concerne (1,1 - 0,n)"

    PLANETE {
        int id
        string nom
        text description
    }
    PNJ {
        int id
        string nom
        int x
        int y
    }
    QUETE {
        int id
        string nom
        text description
        int recompense
    }
    EXERCICE {
        int id
        string type
        int nombre_questions
    }
    JOUEUR {
        int id
        string pseudo
        string email
        string mot_de_passe
        int xp
        int niveau
    }
    PROGRESSION {
        int id
        string statut
        int score
        datetime date_completion
    }
```

## 2. Modèle Relationnel (MRD) et cohérence avec le Back

### Schéma relationnel des tables

- **joueurs** (`id` PK, `pseudo`, `email`, `mot_de_passe`, `xp`, `niveau`)
- **planetes** (`id` PK, `nom`, `description`)
- **pnjs** (`id` PK, `nom`, `x`, `y`, `#planete_id` FK $\rightarrow$ `planetes.id`)
- **quetes** (`id` PK, `nom`, `description`, `recompense`, `#pnj_id` FK $\rightarrow$ `pnjs.id`)
- **exercices** (`id` PK, `type`, `nombre_questions`, `#quete_id` FK $\rightarrow$ `quetes.id`)
- **progressions** (`id` PK, `statut`, `score`, `date_completion`, `#joueur_id` FK $\rightarrow$ `joueurs.id`, `#quete_id` FK $\rightarrow$ `quetes.id`)

### Vérification avec les migrations Laravel (Sprint 1)

- **Tables présentes au Sprint 1 :** `planetes`, `pnjs`, `quetes`, `exercices` (avec `dialogue_pnj` géré directement dans `quetes` ou `pnjs` côté API).
- **Tables prévues pour le Sprint 2 :** `joueurs` (via `users` Laravel) et `progressions` (sauvegarde de l'avancement).
- **Cohérence :** Les clés étrangères (`planete_id`, `pnj_id`, `quete_id`) correspondent aux relations Eloquent (`hasMany` / `belongsTo`) mises en place dans `sg1-backend`.

---

## 3. Diagramme de cas d'utilisation (UML)

### Acteurs

- **Élève de CM1 :** Joue, explore les planètes, parle aux PNJ et résout les quêtes éducatives.
- **Enseignant administrateur :** Gère le contenu pédagogique (planètes, PNJ, quêtes, exercices) et suit les résultats.

### Schéma visuel (UML Use Case)

```mermaid
flowchart LR
    Eleve((Élève de CM1))
    Admin((Enseignant Admin))

    subgraph SMECTA [Plateforme éducative SMECTA]
        UC1([Se connecter / Créer un compte])
        UC2([Déplacer son personnage sur une planète])
        UC3([Parler à un PNJ])
        UC4([Accepter et réaliser une quête / mini-jeu])
        UC5([Consulter son niveau, son XP et son inventaire])
        UC6([Créer / modifier planètes, PNJ et quêtes])
        UC7([Consulter les statistiques de réussite des élèves])
    end

    Eleve --- UC1
    Eleve --- UC2
    Eleve --- UC3
    Eleve --- UC4
    Eleve --- UC5

    Admin --- UC1
    Admin --- UC6
    Admin --- UC7
```
