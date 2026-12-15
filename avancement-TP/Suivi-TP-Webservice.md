# Suivi — TP Webservices REST avec versions

**Binôme** : ETU003916 | ETU004386
**Classe / promotion** : P18 A,B
**Dépôt Git** : https://github.com/KrtLcs07/papeterieL.git

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé                         | Statut  | Temps passé (min) | Commit (hash court) |
| ------ | -------------------------------- | ------- | ----------------- | ------------------- |
| 0      | Préparation                      | fait    | 10                | -                   |
| 1      | Isoler le modèle                 | fait    | 5                 | -                   |
| 2      | Première route API v1            | À faire | 10                | 9447f79             |
| 3      | Codes HTTP et erreurs JSON       | fait    | 15                | f134116             |
| 4      | POST, PUT, DELETE                | À faire |                   |                     |
| 5      | Validation et format d'erreur v1 | À faire |                   |                     |
| 6      | Pourquoi versionner (exercice)   | À faire |                   |                     |
| 7      | Version 2                        | À faire |                   |                     |
| 8      | Dépréciation de la v1            | À faire |                   |                     |
| 9      | Documentation                    | À faire |                   |                     |
| 10     | Facultatif                       | À faire |                   |                     |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
curl -i http://localhost:8000/api/v1/commandes
HTTP/1.1 200 OK

[{"id":1,"id_client":1,"id_utilisateur":2,"date_commande":"2026-12-11 06:35:03","statut":"livree","total":3500,"date_suppression":null},{"id":2,"id_client":2,"id_utilisateur":2,"date_commande":"2026-12-11 06:42:07","statut":"brouillon","total":3000,"date_suppression":null},{"id":3,"id_client":2,"id_utilisateur":1,"date_commande":"2026-12-11 08:36:23","statut":"brouillon","total":1500,"date_suppression":null},{"id":4,"id_client":1,"id_utilisateur":2,"date_commande":"2026-12-11 08:36:46","statut":"livree","total":1500,"date_suppression":null}]
```

### Partie 3 — 404 JSON

```
curl -i http://localhost:8000/api/v1/commandes/99999  
HTTP/1.1 404 Not Found
...
Content-Type: application/json

{"erreur":"Commande introuvable"}    


curl -i http://localhost:8000/api/v1/inconnu 
HTTP/1.1 404 Not Found
...
Content-Type: application/json

{"erreur":"Route introuvable"}    

```

### Partie 4 — POST / PUT / DELETE

```
POST
curl.exe -i -X POST http://localhost:8000/api/v1/commandes -H "Content-Type: application/json" -d "{\"id_client\":1,\"id_utilisateur\":1,\"date_commande\":\"2026-12-15\",\"statut\":\"en_attente\",\"total\":15000}
_____________________________________________________
HTTP/1.1 201 Created
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:51:42 GMT
Connection: close

PUT
curl.exe -i -X PUT http://localhost:8000/api/v1/commandes/1 -H "Content-Type: application/json" -d "{\"id_client\":1,\"id_utilisateur\":1,\"date_commande\":\"2026-12-15\",\"statut\":\"payee\",\"total\":18000}"
______________________________________________________
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:52:51 GMT
Connection: close

DELETE
curl.exe -i -X DELETE http://localhost:8000/api/v1/commandes/1
_______________________________________________________
HTTP/1.1 204 No Content
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:52:57 GMT
Connection: close

```

### Partie 5 — Validation (400)

```
curl -i -X POST http://localhost:8000/api/v1/commandes \
  -H "Content-Type: application/json" -d '{"id_client":"","total":5}'
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Tue, 15 Dec 2026 11:33:14 GMT
Connection: close
X-Powered-By: PHP/8.4.28
Set-Cookie: PHPSESSID=c014689a7824275454f1add936df8d70; path=/
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Set-Cookie: tracy-session=895e0375b3; expires=Wed, 15 Dec 2027 17:33:14 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Content-Type: application/json


{"erreur":"id_client : identifiant invalide"}   

```

### Partie 7 — Liste v2 avec pagination et filtre

```
curl -s "http://localhost:8000/api/v2/commandes?page=1&limite=5&statut=livree"\n

{"data":[{"id":6,"client":1,"montant":{"valeur":7500,"devise":"MGA"},"statut":"livree","date_commande":"2026-12-10 06:42:24"}],"meta":{"page":1,"limite":5,"total":1,"pages":1}}  

curl -s  http://localhost:8000/api/v1/commandes 

[{"id":6,"id_client":1,"id_utilisateur":3,"date_commande":"2026-12-10 06:42:24","statut":"livree","total":7500,"date_suppression":null},{"id":7,"id_client":2,"id_utilisateur":3,"date_commande":"2026-12-15 08:52:51","statut":"validee","total":18000,"date_suppression":null}] 
  
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
curl -i http://localhost:8000/api/v1/commandes | head -n 12
  % Total    % Received % Xferd  Average Speed  Time    Time    Time   Current
     Dload  Upload  Total   Spent   Left   Speed
100    134   0    134   0      0   2438      0                              0
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 12:14:59 GMT
Connection: close
```

---

## 3. Exercice de la partie 6 : classement des changements

| #   | Changement                                       | Compatible ou cassant | Justification (1 phrase)                                                    |
| --- | ------------------------------------------------ | --------------------- | --------------------------------------------------------------------------- |
| 1   | Ajouter le champ `email`                         | Compatible            | on a juste une information de plus .                                        |
| 2   | Renommer `date_cmd` en `date_commande`           | Cassant               | date_cmd casse le code car dans controller on utilise date_commande.        |
| 3   | Passer `montant` à un objet `{valeur, devise}`   | Cassant               | le type de `15000` est objet , ca va planter à l'affichage.                 |
| 4   | Ajouter le paramètre facultatif `?statut=`       | Compatible            | le parametre est facultatif donc ca reste identique .                       |
| 5   | Entourer la liste d'un objet `{ "data": [...] }` | cassant               | on attend un tableau pour la liste or qu on a un objet ici , ca va planter. |
| 6   | Renvoyer 404 au lieu d'une liste vide            | Cassant               | une liste vide va donc etre declarer comme erreur                           |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

1.Si la table est vide : l'api renvoie une liste vide.
Content-Type: application/json
[]

2.Dans la page \commandes ca affiche des données juste bien structurer et les foreign appel affiche exacetement ce qu'il doit afficher si il y a liaison dans json affiche tous ce que les donnée compris dans la table commandes. Il n'y a pas de vrai difference sur les données.

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

   -> v1 et v2 lisent les memes données , ce qui les different c 'est model et controller et le format json. On n'a pas besoinde changer le SQL car on modifie juste ou ajoute juste un oresenter
**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

   -> Si une nouvelle regle de validation apparait , on modifie commande :: valider() . il n y a qu un seul fichier concerné.

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

le filtrer facultatif  ?statut=... aurait pu etre ajouté au v1, on l'a pas fait juste pour garder le v1 stable

---

## 5. Test de non-régression de la v1

| Appel testé              | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
| ------------------------ | ----------------------------------------------- | --------------------------- |
| Liste                    |   oui                                              |                             |
| Un élément               |                                                 |                             |
| Élément inexistant (404) |                                                 |           oui                  |
| Création                 |           oui                                      |                             |
| Validation (400)         |                            oui                     |                             |
| Suppression              |                                                 |                             | oui

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
| ------ | ---------- | --------------------------------------------- |
|    8   |Les guillemets de curl ne passent pas pareil dans cmd.exe et dans Git Bash (\" contre ').   |                   curl.exe avec \" dans cmd.                            |
|   6-7  |notre base est deja date_commande            |  j'ai juste inverser la question           |


---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé)                    | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
| ------ | ------------- | -------------------------------------------- | --------------------------------------------------- | ---------------------------------------- |
| 7      | copilote      | pourquoi de la derniere question de partie 7 | adapatée                                            | lecture                                  |
| Docs   | Copilote      | Peux tu me faire un docs pour mon api        | adapté                                              | lecture                                  |
|        |               |                                              |                                                     |                                          |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
| ------ | -------------------------------- | -------------------------------------- |
|     ETU 1| 1-2-3-5-7-9    |                                        |
|     ETU 2   |   2-4-6-8                               |                                        |

---

## 9. Bilan
**Trois notions retenues :**

1. Différence entre changement compatible et cassant : ajouter un champ ne casse rien, renommer ou changer le format casse les clients, donc on versionne (v1 / v2).
2. Bien utiliser les codes HTTP et toujours répondre en JSON : 201, 204, 400, 404, même pour une route ou une version inexistante.
3. Séparer les données de leur présentation : le SQL et la validation sont partagés, seuls le contrôleur et le presenter changent entre v1 et v2.

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

Uniformiser les erreurs de la v1 avec Reponse::erreur() et écrire des tests PHPUnit pour la v2.
