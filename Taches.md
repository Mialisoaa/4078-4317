Mise en place de l'autochargement des modèles (4078)

Implementation du controleur `OperatorController.php`(4078)

Developpement de l'interface d'administration en mode deconnecte (Offline Bootstrap 5 local).
Creation des modules de gestion : 
    Ajout de prefixes de numeros valables,
    modification dynamique des barèmes de frais par tranches, 
    suivi de la situation globale des comptes clients, 
    calcul automatique des gains de l'operateur.

    Du cote client : 
    Fonctionnaliter : 
        -Formulaire de connexion 
        -Recherche de client existant dans la base (client )
        -si le numero n'existe pas : refus de connexion 
        -Si le numéro existe : ouverture de session 
        -Déconnexion (destruction de session)
    Tout cela c'est dans login.php

Dans detail technique : 
    - Contrôleur :app/Controllers/Client.php 
        -méthodes getLogin / postLogin / getLogout

    -Modèle : app/Models/ClientModel.php 
        -méthode findByTelephone

    -Vue : app/Views/client/login.php 
        -formulaire Bootstrap

    -Filtre de protection des pages client : app/Filters/ClientAuth.php
    -Table clients définie dans base.sql

Opérations client: 

Voir le solde : affiché sur le tableau de bord juste après connexion
Dépôt : 
    -le client saisit un montant
    -le compte est crédité immédiatement
    -une ligne est ajoutée à l'historique
Retrait (automatique) : 
    -le client saisit un montant
    -les frais sont calculés selon le barème par tranche
    - le compte est débité (montant + frais) si le solde est suffisant 
    -sinon message d'erreur
Transfert : 
    -le client saisit le numéro 
    -vérification 
Historique : 
    liste de toutes les opérations du client

Détails techniques (opérations) : 
Contrôleur : app/Controllers/Client.php : 
    -méthodes getDashboard
    -getDepot/postDepot
    -getRetrait/postRetrait
    -getTransfert/postTransfert
    -getHistorique

-Modèles : BaremeFraisModel 
-Vues 
-Barème de frais 

Version 2 (ajout de l'option transfert): 
cote client : 
- Option inclure frais de retrait lors de l'envoi
- Envoi multiple vers plusieurs numéros (divise le montant pour chaque numéro)

du coté operateur : 
Coté opérateur
Configuration des préfixes valable pour les autres opérateurs (ex: 032 et 031, …)
Configuration % en plus de commissions pour les transferts vers les autres opérateurs 
Sur la page “Situation gain via les différents frais” , séparer opérateur et autres opérateurs
Situation des montants à envoyer à chaque opérateur
