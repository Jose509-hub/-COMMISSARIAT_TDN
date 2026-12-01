# COMMISSARIAT_TDN — Système d'Information de Gestion d'un Commissariat de Police (SIGCP)

Application web complète développée avec **Laravel 13** et **MySQL** permettant la gestion informatisée des opérations quotidiennes d'un commissariat de police en Haïti (PNH) : accueil et suivi des plaintes, instruction des affaires judiciaires, contrôle des gardes à vue (délai légal de 48h), gestion du personnel, inventaire des équipements, planification des patrouilles, génération de rapports PDF/Excel et traçabilité par journal d'audit.

---

## Équipe du projet & Répartition des pôles

* **[Nom & Prénom — Membre 1]** : Architecture & Base de données, Authentification sécurisée par Matricule PNH (`RG-01` à `RG-03`), Gestion du Personnel, Affectations, Congés, Logistique (Équipements/Patrouilles), Journal d'Audit (`AuditObserver`), Tableau de bord statistique, Exports Excel et Intégration UI/UX Bootstrap 5.
* **[Nom & Prénom — Membre 2]** : Module Judiciaire (Citoyens, Plaintes & Avenants, Affaires, Auditions, Pièces à conviction), Gardes à vue (contrôle 48h), Transferts et modèles PDF judiciaires (DomPDF).
* **[Nom & Prénom — Membre 3]** *(le cas échéant)* : Contribution UI/UX et tests fonctionnels.

---

## Fonctionnalités principales

* **Authentification & Contrôle d'Accès par Rôles (RBAC) :** Connexion par **Matricule PNH** (`RG-01`), politique de mot de passe robuste (12 caractères minimum avec majuscules, minuscules, chiffres et caractères spéciaux), verrouillage automatique pendant 15 minutes après 5 échecs consécutifs avec alerte d'audit (`RG-02`), changement de mot de passe personnel et séparation stricte des 4 profils (`Admin`, `Commissaire`, `Policier`, `Agent`).
* **Ressources Humaines & Affectations :** Fiches signalétiques des agents, historique des affectations par unité et poste, demande et validation des congés avec décompte automatique du solde.
* **Suivi des Plaintes & Affaires Judiciaires :** Enregistrement des plaintes, gestion des victimes/témoins (y compris citoyens sans pièce d'identité), ouverture d'affaires, auditions, pièces à conviction et génération de récépissés PDF.
* **Gardes à Vue & Transferts :** Suivi du délai légal de 48 heures et ordres de transfert PDF vers le Tribunal (TPI) ou la prison civile.
* **Logistique & Patrouilles :** Inventaire des véhicules, armes et radios, suivi des attributions/retours avec contrôle du kilométrage et planification des patrouilles (filtrage automatique des agents actifs hors congés et affectation multiple d'équipements).
* **Tableau de Bord & Exports :** Indicateurs opérationnels en temps réel (plaintes du mois, GAV actives, taux d'élucidation, disponibilité des véhicules) et exports Excel (`.xlsx`) des plaintes et affaires.
* **Journal d'Audit Immuable :** Enregistrement automatique des opérations sensibles (`CREATE`, `UPDATE`, `DELETE`, `LOGIN_LOCKED`) avec utilisateur, adresse IP et valeurs avant/après.

---

## Prérequis techniques

* **PHP** >= 8.2
* **Composer** >= 2.x
* **MySQL** >= 8.0 ou **MariaDB** >= 10.6 (via XAMPP, WampServer ou Laragon)
* *(Aucune connexion CDN requise pour l'interface : Bootstrap 5 et Bootstrap Icons sont embarqués en local dans `public/assets/`).*

---

## Installation et lancement en local

1. **Cloner le dépôt :**
   ```bash
   git clone https://github.com
   cd COMMISSARIAT_TDN
   ```

2. **Installer les dépendances PHP :**
   ```bash
   composer install
   ```

3. **Configurer l'environnement :**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Ouvrir le fichier `.env` et renseigner les paramètres de connexion à votre base MySQL locale :
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=commissariat_tdn
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Créer la base de données et exécuter les migrations avec les données de test :**
   *(Assurez-vous d'avoir créé une base vide nommée `commissariat_tdn` dans phpMyAdmin ou MySQL).*
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Démarrer le serveur de développement :**
   ```bash
   php artisan serve
   ```
   L'application est accessible à l'adresse : **`http://127.0.0.1:8000`**

---

## Comptes de test préconfigurés (`DatabaseSeeder`)

La connexion s'effectue via le **Matricule PNH** de l'agent (`RG-01`).

| Rôle | Matricule PNH | Mot de passe initial | Périmètre d'accès |
| :--- | :--- | :--- | :--- |
| **Administrateur** | `PNH-ADM-001` | `Pnh@2026!Admin` | Gestion des comptes, du personnel et consultation du journal d'audit |
| **Commissaire** | `PNH-COM-001` | `Pnh@2026!Admin` | Supervision globale, validation des congés, clôture d'affaires, statistiques & exports |
| **Policier (OPJ)** | `PNH-POL-001` | `Pnh@2026!Admin` | Instruction des plaintes/affaires, gardes à vue, attribution d'équipements & patrouilles |
| **Agent** | `PNH-AGT-001` | `Pnh@2026!Admin` | Accueil des plaintes, consultation des patrouilles et demande de congés |

---

## Livrables inclus dans le dépôt

* Code source complet sous architecture **MVC Laravel 13**.
* Fichier de dump SQL (`database/commissariat_tdn.sql`) contenant la structure et les données de démonstration.
