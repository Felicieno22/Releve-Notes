CREATE DATABASE relevenotes;
ALTER DATABASE relevenotes OWNER TO web;
\c relevenotes web;

CREATE TABLE Etudiants(
   idEtudiant SERIAL,
   nomEtudiant VARCHAR(50)  NOT NULL,
   prenomEtudiant VARCHAR(50)  NOT NULL,
   dateNaissance DATE NOT NULL,
   etu VARCHAR(25)  NOT NULL,
   PRIMARY KEY(idEtudiant)
);

CREATE TABLE Semestres(
   idSemestre SERIAL,
   semestre VARCHAR(15)  NOT NULL,
   PRIMARY KEY(idSemestre)
);

CREATE TABLE Matieres(
   idMatiere SERIAL,
   codeMatiere VARCHAR(25)  NOT NULL,
   nomMatiere VARCHAR(50)  NOT NULL,
   credit INTEGER NOT NULL,
   idSemestre INTEGER NOT NULL,
   PRIMARY KEY(idMatiere),
   FOREIGN KEY(idSemestre) REFERENCES Semestres(idSemestre)
);

CREATE TABLE mentions(
   idMention SERIAL,
   nomMention VARCHAR(50)  NOT NULL,
   PRIMARY KEY(idMention)
);

CREATE TABLE notesEtudiants(
   idNote SERIAL,
   note NUMERIC(15,2)   NOT NULL,
   dateExam DATE NOT NULL,
   idEtudiant INTEGER NOT NULL,
   idMatiere INTEGER,
   PRIMARY KEY(idNote),
   FOREIGN KEY(idEtudiant) REFERENCES Etudiants(idEtudiant),
   FOREIGN KEY(idMatiere) REFERENCES Matieres(idMatiere)
);
