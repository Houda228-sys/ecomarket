<?php
require_once __DIR__ . "/../config/database.php";

class Activity {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    // ===================== STATISTIQUES =====================
    public function countUserActivities($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM participations WHERE utilisateur_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    public function countUserODDs($userId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(DISTINCT ao.odd_id)
            FROM participations p
            JOIN activites_odd ao ON p.activite_id = ao.activite_id
            WHERE p.utilisateur_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    public function countUserCompletedProjects($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM activites WHERE createur_id = ? AND statut = 'completed'");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    // ===================== ACTIVITES =====================
    // Liste des activités avec filtres
    public function getAll($filters = []) {
        $query = "SELECT * FROM activites WHERE 1=1";
        $params = [];

        if (!empty($filters['ville'])) {
            $query .= " AND localisation = ?";
            $params[] = $filters['ville'];
        }

        if (!empty($filters['categorie_id'])) {
            $query .= " AND categorie_id = ?";
            $params[] = $filters['categorie_id'];
        }

        if (!empty($filters['odd_id'])) {
            $query .= " AND id IN (SELECT activite_id FROM activites_odd WHERE odd_id = ?)";
            $params[] = $filters['odd_id'];
        }

        $query .= " ORDER BY date_heure DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Détails d'une activité
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM activites WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer une nouvelle activité
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO activites (
                createur_id, type_createur, titre, description, categorie_id, 
                localisation, adresse_precise, latitude, longitude, localisation_id, 
                nom_lieu, est_en_ligne, lien_en_ligne, date_heure, date_heure_fin, 
                max_participants, participants_actuels, recompense_coins, public_cible, 
                niveau_difficulte, prerequis, image, images_supplementaires, tags, 
                statut, est_initiative_citoyenne, date_creation, date_modification
            ) VALUES (
                :createur_id, :type_createur, :titre, :description, :categorie_id, 
                :localisation, :adresse_precise, :latitude, :longitude, :localisation_id, 
                :nom_lieu, :est_en_ligne, :lien_en_ligne, :date_heure, :date_heure_fin, 
                :max_participants, :participants_actuels, :recompense_coins, :public_cible, 
                :niveau_difficulte, :prerequis, :image, :images_supplementaires, :tags, 
                :statut, :est_initiative_citoyenne, NOW(), NOW()
            )
        ");
        return $stmt->execute($data);
    }

    // Participer à une activité (citoyens)
    public function participate($activityId, $userId) {
        // Vérifier si déjà inscrit
        $stmt = $this->db->prepare("SELECT * FROM participations WHERE activite_id = ? AND utilisateur_id = ?");
        $stmt->execute([$activityId, $userId]);
        if ($stmt->rowCount() > 0) {
            return false; // déjà inscrit
        }

        $stmt = $this->db->prepare("
            INSERT INTO participations_activites (activite_id, user_id, role, date_participation)
            VALUES (?, ?, 'citoyen', NOW())
        ");
        return $stmt->execute([$activityId, $userId]);
    }

    // Annuler participation
    public function cancelParticipation($activityId, $userId) {
        $stmt = $this->db->prepare("DELETE FROM participations_activites WHERE activite_id = ? AND user_id = ?");
        return $stmt->execute([$activityId, $userId]);
    }
    public function getAllActivities() {
        $stmt = $this->db->prepare("SELECT * FROM activites ORDER BY date_creation DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
