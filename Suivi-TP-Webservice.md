# Suivi — TP Webservices REST avec versions

**Binôme** : Miaro, Manda
**Classe / promotion** : P18
**Dépôt Git** : https://github.com/MiaroYollan/Webservices.git

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait | 10 min | 9d7c2c6 |
| 1 | Isoler le modèle | Fait | 5 min | 6a04bc4 |
| 2 | Première route API v1 | Fait | 15 min | 43e9a78 |
| 3 | Codes HTTP et erreurs JSON | Fait | 15 min | 45edfb3 |
| 4 | POST, PUT, DELETE | À faire | | |
| 5 | Validation et format d'erreur v1 | À faire | | |
| 6 | Pourquoi versionner (exercice) | À faire | | |
| 7 | Version 2 | À faire | | |
| 8 | Dépréciation de la v1 | À faire | | |
| 9 | Documentation | À faire | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
(commande + réponse)
curl -i http://localhost:8000/api/v1/commandes
HTTP/1.1 200 OK
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:58:02 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: tracy-session=1f126b8a3a; expires=Wed, 15 Dec 2027 14:58:02 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: PHPSESSID=eaace8cdea0a5a29823fb60abb9db8ae; path=/; HttpOnly
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

[{"id":1,"client":"Rakoto","montant":15000,"statut":"en_attente","date_cmd":"2026-12-15"}]
```

### Partie 3 — 404 JSON

```
(commande + réponse)
curl -i http://localhost:8000/api/v1/commandes/99999
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:58:38 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: tracy-session=49b0389883; expires=Wed, 15 Dec 2027 14:58:38 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: PHPSESSID=2c84d3bbcb7d1658cd6b629f1a383013; path=/; HttpOnly
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"erreur":"Commande non trouv\u00e9e"}


curl -i http://localhost:8000/api/v1/inconnu
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Tue, 15 Dec 2026 08:59:08 GMT
Connection: close
X-Powered-By: PHP/8.5.4
Set-Cookie: tracy-session=3a60d84aa6; expires=Wed, 15 Dec 2027 14:59:08 GMT; Max-Age=31557600; path=/; HttpOnly; SameSite=Lax
Set-Cookie: PHPSESSID=60348fcd95d116ca32c36716ac114d55; path=/; HttpOnly
Expires: Thu, 19 Nov 1981 08:52:00 GMT
Cache-Control: no-store, no-cache, must-revalidate
Pragma: no-cache
Content-Type: application/json

{"erreur":"Route introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)
```

### Partie 5 — Validation (400)

```
(commande + réponse)
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | | |
| 2 | Renommer `date_cmd` en `date_commande` | | |
| 3 | Passer `montant` à un objet `{valeur, devise}` | | |
| 4 | Ajouter le paramètre facultatif `?statut=` | | |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | | |
| 6 | Renvoyer 404 au lieu d'une liste vide | | |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

…

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

…

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

…

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

…

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| | | | | |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…


