# ImmoGest

Application web de gestion locative. Elle permet de suivre les biens immobiliers, les locataires, les contrats de location et les paiements de loyers, depuis un tableau de bord unique.

## Fonctionnalités

**Tableau de bord**
- Nombre de biens et de biens disponibles
- Nombre de locataires et de contrats actifs
- Revenus encaissés dans le mois
- Nombre de loyers impayés
- Six derniers paiements
- Contrats qui arrivent à échéance dans les 30 jours

**Gestion des données** (ajout, modification, suppression)
- **Propriétés** : titre, type (appartement, maison, studio, bureau), adresse, loyer mensuel, statut. Recherche par titre ou adresse.
- **Locataires** : nom, prénom, téléphone, e-mail, numéro CIN. Recherche par nom, prénom ou téléphone.
- **Contrats** : bien, locataire, dates de début et de fin, loyer convenu, statut.
- **Paiements** : contrat, mois concerné, date, montant, statut (payé ou en retard). Filtre par mois et totaux (perçu et en retard).

**Règles métier**
- Un bien ne peut avoir qu'un seul contrat actif à la fois.
- Le statut d'un bien passe automatiquement à « occupé » quand un contrat actif est créé, et revient à « disponible » quand plus aucun contrat actif ne le concerne.
- Un bien ou un locataire lié à un contrat actif ne peut pas être supprimé.
- Le loyer d'un contrat et le montant d'un paiement sont préremplis à partir du bien ou du contrat choisi.

**Sécurité**
- Requêtes préparées PDO contre l'injection SQL.
- Échappement des données affichées (`htmlspecialchars`) contre les failles XSS.

## Technologies

- PHP (PDO)
- MySQL
- HTML5, CSS3
- JavaScript (sans framework)

## Structure du projet

```
immogest/
├── index.php              # Tableau de bord
├── database.sql           # Création de la base et données d'exemple
├── includes/
│   ├── db.php             # Connexion à la base (PDO)
│   ├── functions.php      # Fonctions utilitaires et statistiques
│   ├── header.php         # En-tête et menu latéral
│   └── footer.php
├── pages/
│   ├── proprietes.php
│   ├── locataires.php
│   ├── contrats.php
│   └── paiements.php
└── assets/
    └── css/
        └── style.css
```

## Installation

### Prérequis

- Un serveur local avec PHP 8 ou plus et MySQL, par exemple [XAMPP](https://www.apachefriends.org/) ou WAMP
- Un navigateur web

### Étapes

1. **Copier le projet** dans le dossier web de votre serveur et le nommer `immogest`. Avec XAMPP, c'est `C:\xampp\htdocs\immogest`. Le nom du dossier est important : les liens de l'application commencent par `/immogest/`.

2. **Démarrer Apache et MySQL** depuis le panneau de contrôle de XAMPP.

3. **Créer la base de données** : ouvrez [phpMyAdmin](http://localhost/phpmyadmin), onglet **Importer**, puis choisissez le fichier `database.sql`. Il crée la base `gestion_immobiliere`, ses tables et quelques données d'exemple fictives.

4. **Configurer la connexion** dans `includes/db.php` si vos identifiants MySQL sont différents :

   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'gestion_immobiliere');
   ```

5. **Ouvrir l'application** : [http://localhost/immogest/](http://localhost/immogest/)

## Base de données

Quatre tables liées entre elles :

```
proprietes ──< contrats >── locataires
                  │
                  └──< paiements
```

| Table | Rôle |
|---|---|
| `proprietes` | Les biens à louer et leur statut |
| `locataires` | Les personnes qui louent |
| `contrats` | Le lien entre un bien et un locataire, avec dates et loyer |
| `paiements` | Les loyers payés ou en retard, rattachés à un contrat |

## Limites actuelles et pistes d'amélioration

Ce projet est une première version. Ce qui reste à faire pour le rendre utilisable en production :

- Ajouter une **authentification** (le menu affiche pour l'instant un utilisateur fixe). Tant que ce n'est pas fait, ne pas mettre l'application en ligne.
- Protéger les formulaires contre les attaques **CSRF**.
- Faire les suppressions avec des requêtes `POST` plutôt que des liens.
- Ajouter la **pagination** des listes et l'export des données.
- Générer des quittances de loyer en PDF.

## Auteure

Yacine Fall, étudiante en licence 3 génie logiciel.

- GitHub : [yacinefalldev](https://github.com/yacinefalldev)
- LinkedIn : [yacine-fall](https://www.linkedin.com/in/yacine-fall-983006382/)
