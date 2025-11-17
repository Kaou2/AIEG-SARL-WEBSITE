# AIEG-SARL-WEBSITE

Site vitrine professionnel pour AIEG Textile Pro, fabricant de tenues professionnelles pour les industries minières, l'hôtellerie et les universités.

## Fonctionnalités

- **Page d'accueil immersive** avec slider plein écran et sections dédiées à chaque secteur.
- **Navigation dynamique** : chaque bouton de menu affiche uniquement la section concernée.
- **Formulaire de contact** (Nom complet, Entreprise, Secteur prioritaire, Message) connecté à une base SQLite.
- **API PHP** (`contact_submit.php`) pour stocker les demandes dans `data/contacts.db`.
- **Interface administrateur** (`admin.php`) affichant les messages reçus dans un tableau responsive.

## Prérequis

- PHP 8+ avec l'extension `pdo_sqlite` activée (présente par défaut sur les images officielles).

## Lancer le site en local

```bash
php -S 0.0.0.0:8000
```

Puis ouvrez [http://localhost:8000](http://localhost:8000) pour accéder au site public et [http://localhost:8000/admin.php](http://localhost:8000/admin.php) pour consulter les messages.

Les données sont stockées dans le fichier `data/contacts.db`. Vous pouvez le sauvegarder ou le supprimer pour réinitialiser la base.
