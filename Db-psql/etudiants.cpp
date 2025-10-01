#include <iostream>
#include <vector>
#include <string>
#include <random>
#include <pqxx/pqxx>

// Fonction pour générer un ID étudiant unique
std::string generateEtuId(int index) {
    return "ETU" + std::string(6 - std::to_string(index).length(), '0') + std::to_string(index);
}

// Fonction principale d'insertion
void insertEtudiants(int nombreEtudiants) {
    std::vector<std::string> noms = {
        "RASOA", "RAKOTO", "RANDRIA", "ANDRIANA", "RAFARA", "RAJAO", "ZANAKA", 
        "RAFANOME", "ANDRIATSITO", "RAVO", "RAVAKA", "TOVO", "SOLO", "BEKO", 
        "RAFENINA", "MAHEFA", "HERY", "ANDRIANAIVO", "RAMIARAMANANA", "RAFALIMANANA", 
        "TINA", "VONY", "FANEVA", "LOVA", "RANDRIAMAMPANDRY", "RAVOSOA", "RAKOTOMALALA", 
        "RAZAFINDRATSIMBA", "FARA", "ROSE", "MIARY", "HASINA", "SAMOELA", "MICKAEL", 
        "RAJAOMARIA", "HENINTSOA", "FANOMEZANTSOA", "RANDRIANAVALONA", "RABE", 
        "RAMAMONJISOA", "RAKOTONIRINA", "RAKOTOMANGA", "ANDRIANARIVO", "RAHARINIRINA", 
        "RAMAHEFARISOA", "TSILAVO", "RIJA", "HARRY", "FABIENNE", "FLORENT"
    };

    std::vector<std::string> prenoms = {
        "Nirina", "Andry", "Fanja", "Toky", "Miora", "Aina", "Zo", "Faly", "Tiana", 
        "Soa", "Hery", "Fenitra", "Rina", "Haingo", "Miary", "Haja", "Vonjy", 
        "Sarobidy", "Faneva", "Mandresy", "Tahiana", "Ralisoa", "Mbolatiana", 
        "Faniry", "Njaka", "Tiavina", "Tahina", "Mahery", "Rasoanaivo", "Malala", 
        "Miora", "Sariaka", "Velo", "Njara", "Manitra", "Ny Aina", "Haingo", 
        "Soa", "Ony", "Fitia", "Razanatsimba", "Fahatra", "Hafaliana", "Hasina", 
        "Koloina", "Zina", "Fandresena", "Razafimahefa", "Ny Riana", "Tantely"
    };

    std::random_device rd;
    std::mt19937 rng(rd());
    std::uniform_int_distribution<int> distNom(0, noms.size() - 1);
    std::uniform_int_distribution<int> distPrenom(0, prenoms.size() - 1);
    std::uniform_int_distribution<int> distAnnee(1989, 2009);
    std::uniform_int_distribution<int> distMois(1, 12);
    std::uniform_int_distribution<int> distJour(1, 28); // Simplification pour éviter les dates invalides

    // Connexion à la base de données
    std::string user = "web", pwd = "web", db = "relevenotes";
    std::string ip = "127.0.0.1", port = "5432";
    std::string dsn = "dbname=" + db + " user=" + user + " password=" + pwd + " hostaddr=" + ip + " port=" + port;

    try {
        pqxx::connection connection(dsn);
        pqxx::work trans(connection);

        for (int i = 1; i <= nombreEtudiants; ++i) {
            std::string nom = noms[distNom(rng)];
            std::string prenom = prenoms[distPrenom(rng)];
            int annee = distAnnee(rng);
            int mois = distMois(rng);
            int jour = distJour(rng);

            std::ostringstream dateNaissance;
            dateNaissance << annee << "-" 
                          << (mois < 10 ? "0" : "") << mois << "-" 
                          << (jour < 10 ? "0" : "") << jour;

            std::string etuId = generateEtuId(i);

            // Construction de la requête SQL
            std::string sql = "INSERT INTO Etudiants (nomEtudiant, prenomEtudiant, dateNaissance, etu) "
                              "VALUES ($1, $2, $3, $4)";
            trans.exec_params(sql, nom, prenom, dateNaissance.str(), etuId);

            if (i % 1000 == 0) {
                std::cout << i << " étudiants insérés..." << std::endl;
            }
        }

        trans.commit();
        std::cout << "Insertion de " << nombreEtudiants << " étudiants terminée !" << std::endl;
    } catch (const std::exception &e) {
        std::cerr << "Erreur : " << e.what() << std::endl;
    }
}

int main() {
    const int nombreEtudiants = 83500;
    insertEtudiants(nombreEtudiants);
    return 0;
}
