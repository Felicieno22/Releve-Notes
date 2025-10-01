#include <iostream>
#include <vector>
#include <random>
#include <pqxx/pqxx>

// Fonction pour générer une note aléatoire sur 20 avec une décimale
float generateNote() {
    std::random_device rd;
    std::mt19937 rng(rd());
    std::uniform_real_distribution<float> dist(0.0f, 20.0f);
    return std::round(dist(rng) * 10) / 10; // Arrondi à une décimale
}

// Fonction pour insérer les notes dans la base de données
void insertNotes(int nombreEtudiants) {
    // Matières et dates d'examen
    std::vector<int> matieres = {1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12};
    std::vector<std::string> datesExamens = {
        "2024-01-10", "2024-01-15", "2024-01-20", "2024-01-25", "2024-02-05", "2024-02-10", // Semestre 1
        "2024-06-10", "2024-06-15", "2024-06-20", "2024-06-25", "2024-07-05", "2024-07-10"  // Semestre 2
    };

    // Connexion PostgreSQL
    std::string user = "web", pwd = "web", db = "relevenotes";
    std::string ip = "127.0.0.1", port = "5432";
    std::string dsn = "dbname=" + db + " user=" + user + " password=" + pwd + " hostaddr=" + ip + " port=" + port;

    try {
        pqxx::connection connection(dsn);
        pqxx::work trans(connection);

        for (int etudiantId = 1; etudiantId <= nombreEtudiants; ++etudiantId) {
            for (size_t i = 0; i < matieres.size(); ++i) {
                float note = generateNote();
                std::string sql = "INSERT INTO notesEtudiants (note, dateExam, idEtudiant, idMatiere) "
                                  "VALUES ($1, $2, $3, $4)";
                trans.exec_params(sql, note, datesExamens[i], etudiantId, matieres[i]);
            }

            // if (etudiantId % 1000 == 0) {
            //     std::cout << etudiantId << " étudiants traités..." << std::endl;
            // }
        }

        trans.commit();
        std::cout << "Insertion des notes pour " << nombreEtudiants << " étudiants terminée !" << std::endl;
    } catch (const std::exception &e) {
        std::cerr << "Erreur : " << e.what() << std::endl;
    }
}


int main() {
    const int nombreEtudiants = 83334;
    insertNotes(nombreEtudiants);
    return 0;
}
