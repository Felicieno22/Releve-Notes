CREATE OR REPLACE FUNCTION releve_etudiant(
    p_idetudiant INT,
    p_idsemestre INT
) 
RETURNS TABLE (
    idetudiant INT,
    semestre INT,
    codematiere TEXT,
    nommatiere TEXT,
    credit INT,
    note NUMERIC,
    dateexam Date
) 
LANGUAGE plpgsql
AS $$
BEGIN
    RETURN QUERY
    SELECT 
        n.idetudiant,
        s.idsemestre,
        m.codematiere::TEXT,
        m.nommatiere::TEXT,
        CASE
            -- Si une note < 6 existe, tous les crédits pour notes < 10 sont 0
            WHEN (
                SELECT COUNT(*) 
                FROM notesetudiants n2
                JOIN matieres m2 ON n2.idmatiere = m2.idmatiere
                WHERE n2.idetudiant = p_idetudiant
                  AND n2.note < 6
                  AND m2.idsemestre = p_idsemestre
            ) > 0 AND n.note < 10 THEN 0

            -- Crédits si la note >= 10
            WHEN n.note >= 10 THEN m.credit

            -- Crédits si la note est entre 6 et 10 inclus ET qu'il y a au maximum 2 matières dans cette plage
            WHEN n.note < 10 AND n.note >= 6 AND (
                SELECT COUNT(*) 
                FROM notesetudiants n2
                JOIN matieres m2 ON n2.idmatiere = m2.idmatiere
                WHERE n2.idetudiant = p_idetudiant
                  AND n2.note < 10
                  AND n2.note >= 6
                  AND m2.idsemestre = p_idsemestre
            ) <= 2 THEN m.credit

            -- Pas de crédit dans les autres cas
            ELSE 0
        END AS credit,
        n.note,
        n.dateexam 
    FROM 
        notesetudiants n
    JOIN 
        matieres m ON n.idmatiere = m.idmatiere
    JOIN 
        semestres s ON m.idsemestre = s.idsemestre
    WHERE 
        n.idetudiant = p_idetudiant AND s.idsemestre = p_idsemestre;
END;
$$;
