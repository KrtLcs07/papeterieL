# API des commandes

Base URL locale : `http://localhost:8000`.

Les corps des requêtes d'écriture sont en JSON (`Content-Type: application/json`).
Les exemples ci-dessous illustrent les réponses possibles ; les identifiants et les
données dépendent du contenu de la base.

## API v1

La v1 renvoie les lignes de la base telles quelles. La liste n'a ni pagination ni
filtre. Toutes les routes v1 ajoutent les en-têtes `Deprecation: true`,
`Sunset: Wed, 30 Jun 2027 23:59:59 GMT` et
`Link: </api/v2>; rel="successor-version"`.

| Verbe | Adresse | Description | Codes de retour |
|---|---|---|---|
| GET | `/api/v1/commandes` | Liste brute des commandes, triée par identifiant. | 200 |
| GET | `/api/v1/commandes/{id}` | Renvoie une commande. | 200, 404 |
| POST | `/api/v1/commandes` | Crée une commande. | 201, 400 |
| PUT | `/api/v1/commandes/{id}` | Remplace les données modifiables d'une commande. | 200, 400, 404 |
| DELETE | `/api/v1/commandes/{id}` | Supprime définitivement une commande. | 204, 404 |

### GET `/api/v1/commandes`

```bash
curl -i http://localhost:8000/api/v1/commandes
```

Exemple de réponse `200 OK` :

```json
[
  {
    "id": 42,
    "id_client": 1,
    "id_utilisateur": 2,
    "date_commande": "2026-12-15 10:30:00",
    "statut": "validee",
    "total": 15000,
    "date_suppression": null
  }
]
```

### GET `/api/v1/commandes/{id}`

```bash
curl -i http://localhost:8000/api/v1/commandes/42
```

Exemple de réponse `200 OK` : la commande est renvoyée sous la même forme brute que
dans la liste. Si elle n'existe pas, la réponse est `404 Not Found` :

```json
{"erreur":"Commande introuvable"}
```

### POST `/api/v1/commandes`

```bash
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "id_client": 1,
    "id_utilisateur": 2,
    "date_commande": "2026-12-15",
    "statut": "validee",
    "total": 15000
  }'
```

Réponse `201 Created` :

```json
{"id":43}
```

Une erreur de validation renvoie `400 Bad Request`, par exemple :

```json
{"erreur":"montant : nombre positif ou nul attendu"}
```

### PUT `/api/v1/commandes/{id}`

Le PUT attend les champs de la commande à remplacer.

```bash
curl -i -X PUT http://localhost:8000/api/v1/commandes/42 \
  -H "Content-Type: application/json" \
  -d '{
    "id_client": 1,
    "id_utilisateur": 2,
    "date_commande": "2026-12-15",
    "statut": "livree",
    "total": 15000
  }'
```

Réponse `200 OK` :

```json
{"message":"Commande modifiée"}
```

Une commande inexistante renvoie `404 Not Found`; une donnée invalide renvoie
`400 Bad Request`.

### DELETE `/api/v1/commandes/{id}`

```bash
curl -i -X DELETE http://localhost:8000/api/v1/commandes/42
```

Réponse `204 No Content`, sans corps. Une commande inexistante renvoie
`404 Not Found`.

## API v2

La v2 transforme les lignes avec son présentateur. La liste est paginée par défaut
avec `page=1` et `limite=10`. Le filtre `statut` est facultatif et correspond
littéralement à la valeur stockée.

| Verbe | Adresse | Description | Codes de retour |
|---|---|---|---|
| GET | `/api/v2/commandes` | Liste paginée, filtrable par statut, avec métadonnées. | 200, 400 |
| GET | `/api/v2/commandes/{id}` | Renvoie une commande présentée en v2. | 200, 404 |
| POST | `/api/v2/commandes` | Crée une commande à partir des champs v2. | 201, 400 |
| PUT | `/api/v2/commandes/{id}` | Remplace les données de la commande avec les champs v2. | 200, 400, 404 |
| DELETE | `/api/v2/commandes/{id}` | Supprime définitivement une commande. | 204, 404 |

Les erreurs v2 suivent cette structure :

```json
{
  "erreur": {
    "code": "VALIDATION",
    "message": "Les données de la commande sont invalides.",
    "champs": {
      "montant": "nombre positif ou nul attendu"
    }
  }
}
```

### GET `/api/v2/commandes`

`page` et `limite` doivent être des entiers strictement positifs. `meta.total`
indique le nombre de commandes correspondant au filtre, avant pagination.

```bash
curl -i "http://localhost:8000/api/v2/commandes?page=1&limite=10&statut=livree"
```

Exemple de réponse `200 OK` :

```json
{
  "data": [
    {
      "id": 42,
      "client": 1,
      "montant": {"valeur": 15000, "devise": "MGA"},
      "statut": "livree",
      "date_commande": "2026-12-15 10:30:00"
    }
  ],
  "meta": {
    "page": 1,
    "limite": 10,
    "total": 1,
    "pages": 1
  }
}
```

Paramètres invalides : `400 Bad Request`, avec les champs concernés dans
`erreur.champs`.

### GET `/api/v2/commandes/{id}`

```bash
curl -i http://localhost:8000/api/v2/commandes/42
```

Réponse `200 OK` :

```json
{
  "data": {
    "id": 42,
    "client": 1,
    "montant": {"valeur": 15000, "devise": "MGA"},
    "statut": "validee",
    "date_commande": "2026-12-15 10:30:00"
  }
}
```

Si la commande n'existe pas, réponse `404 Not Found` :

```json
{
  "erreur": {
    "code": "NOT_FOUND",
    "message": "Commande introuvable.",
    "champs": []
  }
}
```

### POST `/api/v2/commandes`

Le champ `client` est facultatif. `montant` peut être fourni sous la forme
`{"valeur": ..., "devise": "MGA"}`. L'identifiant de l'utilisateur, le statut et
la date restent requis.

```bash
curl -i -X POST http://localhost:8000/api/v2/commandes \
  -H "Content-Type: application/json" \
  -d '{
    "client": 1,
    "id_utilisateur": 2,
    "date_commande": "2026-12-15",
    "statut": "validee",
    "montant": {"valeur": 15000, "devise": "MGA"}
  }'
```

Réponse `201 Created` :

```json
{"data":{"id":43}}
```

Une erreur de validation renvoie `400 Bad Request` avec les erreurs par champ
dans `erreur.champs`.

### PUT `/api/v2/commandes/{id}`

Le PUT attend les données à remplacer, dans le format v2.

```bash
curl -i -X PUT http://localhost:8000/api/v2/commandes/42 \
  -H "Content-Type: application/json" \
  -d '{
    "client": 1,
    "id_utilisateur": 2,
    "date_commande": "2026-12-15",
    "statut": "livree",
    "montant": {"valeur": 15000, "devise": "MGA"}
  }'
```

Réponse `200 OK` :

```json
{"data":{"message":"Commande modifiée"}}
```

Une commande inexistante renvoie `404 Not Found`; une erreur de validation renvoie
`400 Bad Request` avec le détail dans `erreur.champs`.

### DELETE `/api/v2/commandes/{id}`

```bash
curl -i -X DELETE http://localhost:8000/api/v2/commandes/42
```

Réponse `204 No Content`, sans corps. Une commande inexistante renvoie `404 Not
Found` avec une erreur structurée v2.

## Différences entre les versions

| Changement | v1 | v2 |
|---|---|---|
| Enveloppe de la liste | Tableau JSON brut. | Objet `{ "data": [...], "meta": {...} }`. |
| Champ date | `date_commande` brut de la base. | `date_commande` présenté. |
| Montant | Champ `total` numérique. | `montant` sous la forme `{ "valeur": ..., "devise": "MGA" }`. |
| Pagination | Aucune. | `?page=1&limite=10`, avec les métadonnées de pagination. |
| Filtre | Aucun. | Filtre facultatif `?statut=...`. |
| Erreurs de validation | Message simple dans `erreur`. | Code, message général et détails par champ dans `erreur.champs`. |

**Écart avec le tableau de la partie 7 :** le cahier cite `date_cmd` et `montant`
comme noms v1, mais le présentateur v1 renvoie la ligne brute de la base, dont les
champs sont `date_commande` et `total`. Ces noms réels sont documentés ici pour
rester conformes à la réponse v1 existante.

## Dépréciation et retrait

- **Dépréciation de la v1 : 15 décembre 2026.** Les réponses v1 annoncent la
  dépréciation avec `Deprecation: true` et indiquent la v2 comme version successeur.
- **Retrait (`Sunset`) : 30 juin 2027 à 23:59:59 GMT**, soit la valeur exacte de
  l'en-tête `Sunset: Wed, 30 Jun 2027 23:59:59 GMT`.

## Migrer un client v1 vers v2

1. Remplacer `/api/v1` par `/api/v2` et vérifier la réponse enveloppée dans `data`.
2. Pour les listes, lire `meta` et avancer avec `page` et `limite`; utiliser `statut` si nécessaire.
3. Lire `montant.valeur` et `montant.devise` au lieu du champ numérique `total`.
4. Utiliser `date_commande` et traiter les erreurs via `erreur.code`, `erreur.message` et `erreur.champs`.
5. Tester les appels de lecture et d'écriture en v2 avant le retrait de la v1 au 30 juin 2027.
