INSERT INTO Etudiants (nomEtudiant,prenomEtudiant,dateNaissance,etu) VALUES
('RAKOTOSON', 'Edward', '2004-11-23', 'ETU001999'),
('ANDRINIAINA', 'Patrick', '2004-03-08', 'ETU002032'),
('MAMINIRINA', 'Claudine', '2003-08-12', 'ETU002018'),
('RAKOTO', 'Gaetan', '2004-10-06', 'ETU002051'),
('TIAVINA', 'Daniella', '2003-01-17', 'ETU001993'),
('NOMENA', 'Rindra', '2005-02-15', 'ETU002009'),
('ONITIANA', 'Charles', '2004-12-29', 'ETU002005');

INSERT INTO Semestres (semestre) VALUES
('S1'),
('S2');

INSERT INTO Matieres (codeMatiere,nomMatiere,credit,idSemestre) VALUES
-- Matieres S1
('MTH102','Analyse Mathématique',6,1),
('INF107','Informatique de Base',4,1),
('ORG101','Techniques de communication',4,1),
('INF101','Programmation procédurale',7,1),
('MTH101','Arithmétique et nombres',4,1),
('INF104','HTML et Introduction au Web',5,1),
-- Matieres S2
('INF105','Maintenance matériel et logiciel',4,2),
('INF102','Bases de données relationnelles',5,2),
('MTH103','Calcul Vectoriel et Matriciel',6,2),
('INF103','Bases administration système',5,2),
('INF106','Compléments de programmation',6,2),
('MTH105','Probabilité et Statistique',4,2);

INSERT INTO mentions (nomMention) VALUES
('AJ.'),
('Comp.'),
('P'),
('AB'),
('B'),
('TB');

