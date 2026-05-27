DROP DATABASE IF EXISTS budgeto;

CREATE DATABASE budgeto;

USE budgeto;


CREATE TABLE utilisateur (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL UNIQUE,
    mdp VARCHAR(50) NOT NULL);

CREATE TABLE categorie_rev(
    id_cat_rev INT PRIMARY KEY AUTO_INCREMENT,
    nom_categorie VARCHAR(50) NOT NULL,
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

CREATE TABLE revenu (
    id_revenue INT PRIMARY KEY AUTO_INCREMENT,
    objet VARCHAR(50) NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date_transaction DATE NOT NULL,
    id_cat_rev INT,
    FOREIGN KEY (id_cat_rev) REFERENCES categorie_rev(id_cat_rev)    
);

CREATE TABLE categorie_dep(
    id_cat_dep INT PRIMARY KEY AUTO_INCREMENT,
    nom_categorie VARCHAR(50) NOT NULL,
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
);

CREATE TABLE depense (
    id_depense INT PRIMARY KEY AUTO_INCREMENT,
    objet VARCHAR(50) NOT NULL,
    montant DECIMAL(10,2) NOT NULL,
    date_transaction DATE NOT NULL,
    commentaire VARCHAR(255) NULL,
    id_cat_dep INT,
    FOREIGN KEY (id_cat_dep) REFERENCES categorie_dep(id_cat_dep)  
);
CREATE TABLE type_objectif(
    id_type INT PRIMARY KEY AUTO_INCREMENT,
    nom_type VARCHAR(50) NOT NULL 
);
CREATE TABLE statut_objectif(
    id_statut INT PRIMARY KEY AUTO_INCREMENT,
    nom_statut VARCHAR(50) NOT NULL
);
CREATE TABLE objectif (
    id_objectif INT PRIMARY KEY AUTO_INCREMENT,
    nom_objectif VARCHAR(100) NOT NULL,
    montant_cible DECIMAL(10,2) NOT NULL,
    montant_atteint DECIMAL(10,2) DEFAULT 0,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    id_type INT,
    id_statut INT,
    id_user INT,
    FOREIGN KEY (id_type) REFERENCES type_objectif(id_type),
    FOREIGN KEY (id_statut) REFERENCES statut_objectif(id_statut),
    FOREIGN KEY (id_user) REFERENCES utilisateur(id_user)
    
);

