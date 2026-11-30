# COMMISSARIAT_TDN — Système d'Information de Gestion d'un Commissariat de Police (SIGCP)

Application web complète développée avec **Laravel 11** et **MySQL** permettant la gestion informatisée des opérations quotidiennes d'un commissariat de police en Haïti (PNH) : accueil et suivi des plaintes, instruction des affaires judiciaires, contrôle des gardes à vue (délai légal de 48h), gestion du personnel, inventaire des équipements, planification des patrouilles, génération de rapports PDF/Excel et traçabilité par journal d'audit.

---

## Équipe du projet & Répartition des rôles

* **[Nom & Prénom — Développeur 1]** : Architecture & Base de données, Authentification & RBAC, Gestion du Personnel, Affectations, Congés, Logistique (Équipements/Patrouilles) et Journal d'Audit (`AuditObserver`).
* **[Nom & Prénom — Développeur 2]** : Module Judiciaire (Citoyens, Plaintes & Avenants, Affaires, Auditions, Pièces à conviction), Gardes à vue (alerte 48h), Transferts et modèles PDF judiciaires.
* **[Nom & Prénom — Développeur 3]** : Intégration UI/UX responsive (Bootstrap 5 / Tailwind CSS), Tableau de bord statistique en temps réel et Exports Excel.

---

## Fonctionnalités principales

* **Authentification & Contrôle d'Accès par Rôles (RBAC) :** 4 profils distincts (`Admin`, `Commissaire`, `Policier`, `Agent`) protégés par middlewares personnalisés.
* **Ressources Humaines & Affectations :** Fiches signalétiques des agents (matricule PNH), historique des affectations par service, demande et validation des congés avec décompte automatique du solde.
* **Suivi des Plaintes & Affaires Judiciaires :** Enregistrement des plaintes avec génération automatique des numéros de PV, gestion des victimes/témoins (y compris citoyens sans pièce d'identité via numéro provisoire), ouverture d'affaires, auditions et pièces à conviction.
* **Gardes à Vue & Transferts :** Suivi chronométrique du délai légal de 48 heures, prolongations motivées et ordres de transfert vers le Tribunal (TPI) ou la prison civile.
* **Logistique & Patrouilles :** Inventaire des véhicules, armes et radios, suivi des attributions/retours (kilométrage) et planification des patrouilles (filtrage automatique des agents disponibles hors congés).
* **Journal d'Audit Immuable :** Enregistrement automatique des opérations sensibles (`CREATE`, `UPDATE`, `DELETE`) avec utilisateur, adresse IP et valeurs avant/après.
* **Rapports & Exports :** Génération de procès-verbaux et bordereaux en **PDF (DomPDF)** et exports statistiques en **Excel (Laravel-Excel)**.

---

## Prérequis techniques

* **PHP** >= 8.2
* **Composer** >= 2.x
* **MySQL** >= 8.0 ou **MariaDB** >= 10.6 (via XAMPP, WampServer ou Laragon)
* **Node.js & NPM** (optionnel pour la compilation des assets front-end)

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

| Rôle | Email | Mot de passe | Périmètre d'accès |
| :--- | :--- | :--- | :--- |
| **Administrateur** | `admin@pnh.ht` | `password123` | Gestion des comptes, du personnel et consultation du journal d'audit |
| **Commissaire** | `commissaire@pnh.ht` | `password123` | Supervision globale, validation des congés, clôture d'affaires, statistiques |
| **Policier (OPJ)** | `policier@pnh.ht` | `password123` | Instruction des plaintes/affaires, gardes à vue, attribution d'équipements |
| **Agent** | `agent@pnh.ht` | `password123` | Accueil des plaintes, consultation des patrouilles et demande de congés |

---

## Livrables inclus dans le dépôt

* Code source complet sous architecture **MVC Laravel 11**.
* Fichier de dump SQL (`database/commissariat_tdn.sql`) contenant la structure et les données de démonstration.
