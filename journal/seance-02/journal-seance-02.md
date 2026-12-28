# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** 1813
| **Nom et prénom** RAJAONARIVELO Andrianomena Yval
| **Date** | |
| **Durée réelle** | |
| **Dépôt public** | |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | x |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | x |
| Échappement et failles XSS | x | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| | 1 | | | |
| | 2 | | | |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :La 1er exécution crée le fichier pret.sqlite et insère les données. La 2ᵉ exécution réinitialise complètement la base en supprimant d'abord les tables (DROP TABLE IF EXISTS), puis en les recréant avec le jeu de données initial.
PDO permettant d'attraper les erreurs dans un bloc try/catch et d'annuler les transactions avec $pdo->rollBack().
le fichier `.sqlite` n'est-il pas versionné , il généré localement qui évolue au fil des opérations

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :<?= ... ?> est la syntaxe courte équivalente à <?php echo ... ?> pour afficher directement une expression PHP dans le HTML.
int devant $eq['id'] Permet de forcer le transtypage en entier (cast entier) afin de s'assurer que seuls des chiffres valides sont passés dans l'URL.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :le rafraîchissement avec F5 recharge simplement la page detail.php (requête GET) sans soumettre à nouveau le formulaire

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :40 lignes par fichier (structure <head>, barre de navigation navbar et pied de page footer).
include émet un avertissement (Warning) si le fichier est absent et continue l'exécution, tandis que require provoque une erreur fatale (Fatal Error) et arrête immédiatement le script.
Les variables partagées utilisent la portée globale du script ; si une variable (comme $title ou $pdo) est modifiée accidentellement dans un fichier inclus, cela impacte le reste du script.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :Non. La requête préparée neutralise l'injection SQL au niveau de la base de données.
Non. Ils protègent La requête préparée protège le serveur/BDD contre les altérations de commandes SQL , L'échappement HTML (htmlspecialchars) protège le navigateur client contre l'exécution de scripts malveillants lors du rendu

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | | |
| E-mail invalide | | |
| Retour antérieur à la sortie | | |
| Prêt valide : prêt enregistré, état de l'équipement modifié | | |
| Actualisation (F5) après enregistrement | | |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | | |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
$stmt = $pdo->query("SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%'");
- **Recherche normale** (valeur saisie et résultat) : Vidéoprojecteur : VP-001
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%'
- **Correction appliquée** (copiez la ligne de code) :
$stmt = $pdo->prepare("SELECT * FROM equipements WHERE designation LIKE ?");
$stmt->execute(['%' . $q . '%']);
- **Résultat après correction** :aucun résultat trompeur


### Expérience B : faille XSS

- **Ligne de code sans échappement** :<span><strong><?= $p['emprunteur'] ?></strong></span>
- **Valeur enregistrée** :<script>alert('XSS')</script>
- **Comportement observé dans la page** :Une boîte de dialogue s'ouvre automatiquement au chargement de la page de detail
- **Explication** :Comme le texte n'a pas été filtré avant l'injection dans le HTML, le navigateur a interprété les balises <script> comme du code JavaScript exécutable
- **Correction appliquée et résultat** :
<span><strong><?= e($p['emprunteur']) ?></strong></span>
---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> get affiche les info passer a url en haut de navigateur , post cache les info passer

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

>

**3. Rôle de `htmlspecialchars`, et faille évitée**

>

**4. Pourquoi rediriger après un POST réussi ?**

>

**5. Différence entre `include` et `require`**

> include c est importation des utilitaires , require est un champ obligatoire

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

>

---

## 9. Bilan

- **Une notion maintenant claire** :Le pattern PRG (Post/Redirect/Get) pour éviter le double envoi de formulaire et l'usage des transactions PDO pour garantir l'intégrité des données
- **Une notion encore floue** :La gestion avancée des erreurs PDO et des clés étrangères en SQLite.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.Mélange du code SQL et du HTML dans un même fichier.
  2.Duplication des blocs de connexion et de vérification des paramètres GET.
  3.Absences de routage unique (chaque page HTML/PHP est un fichier physique séparé).
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | x |
| Connexion et requêtes avec PDO | ☐ | ☐ | x | ☐ |
| Requêtes préparées | ☐ | ☐ | x | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | x | ☐ |
| Échappement et failles XSS | ☐ | ☐ | x | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [x] Tag `seance-02` créé et poussé
