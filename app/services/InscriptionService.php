<?php

namespace App\Services;

use App\Models\Factory;
use TABLES;

class InscriptionService
{
    public static function dataListeCycles()
    {
        $fc = new Factory();
        return $fc->raw("SELECT code_cycle, libelle_cycle FROM cycles WHERE statut_cycle = 'actif'");
    }

    public static function dataListeFilieres($cycle_code)
    {
        $fc = new Factory();
        return $fc->raw("SELECT code_filiere, libelle_filiere FROM filieres WHERE cycle_code = ? AND statut_filiere = 'actif'", [$cycle_code]);
    }

    public static function dataListeNiveaux()
    {
        $fc = new Factory();
        $sql = "SELECT * FROM niveaux n
                WHERE n.statut_niveau = 'actif'";
        return $fc->raw($sql);
    }

    public static function dataListeClasses($niveau_code, $filiere_code)
    {
        $fc = new Factory();
        return $fc->raw("SELECT code_classe, libelle_classe FROM classes WHERE niveau_code = ? AND filiere_code = ? AND statut_classe = 'actif'", [$niveau_code, $filiere_code]);
    }

    public static function getStudentByMatricule($matricule)
    {
        $fc = new Factory();
        return $fc->find(TABLES::ETUDIANTS, 'matricule_etudiant', $matricule);
    }

public static function getLastInscription($etudiant_code)
    {
        $fc = new Factory();
        $sql = "SELECT i.*, c.libelle_classe, n.libelle_niveau, n.code_niveau, f.libelle_filiere, f.code_filiere, cy.code_cycle, cy.libelle_cycle
                FROM inscriptions i
                JOIN classes c ON i.classe_code = c.code_classe
                JOIN niveaux n ON c.niveau_code = n.code_niveau
                JOIN filieres f ON c.filiere_code = f.code_filiere
                JOIN cycles cy ON f.cycle_code = cy.code_cycle
                WHERE i.etudiant_code = ?
                ORDER BY i.created_at_inscription DESC
                LIMIT 1";
        return $fc->raw($sql, [$etudiant_code], 'fetch');
    }

    public static function getStudentPayments($etudiant_code)
    {
        $fc = new Factory();
        $sql = "SELECT p.*, i.etudiant_code, i.classe_code
                FROM paiements p
                LEFT JOIN inscriptions i ON p.reference_paiement LIKE CONCAT('%', i.code_inscription, '%')
                WHERE i.etudiant_code = ?
                ORDER BY p.date_paiement DESC";
        return $fc->raw($sql, [$etudiant_code]);
    }

    public static function getStudentEmploisDuTemps($classe_code)
    {
        $fc = new Factory();
        $sql = "SELECT e.jour, e.heure_debut, e.heure_fin, m.libelle_matiere, s.libelle_salle, en.nom_enseignant
                FROM emplois_temps e
                JOIN matieres m ON e.matiere_code = m.code_matiere
                JOIN salles s ON e.salle_code = s.code_salle
                JOIN enseignants en ON e.enseignant_code = en.code_enseignant
                WHERE e.classe_code = ? AND e.statut_emploi = 'actif'
                ORDER BY FIELD(e.jour, 'lundi','mardi','mercredi','jeudi','vendredi','samedi','dimanche'), e.heure_debut";
        return $fc->raw($sql, [$classe_code]);
    }

    public static function getStudentParent($etudiant_code)
    {
        $fc = new Factory();
        return $fc->find('parents', 'etudiant_code', $etudiant_code);
    }

    public static function getStudentDocuments($etudiant_code)
    {
        $fc = new Factory();
        $sql = "SELECT d.*
                FROM dossier_etudiant d
                WHERE d.etudiant_code = ?
                ORDER BY d.created_at_dossier_etudiant DESC";
        return $fc->raw($sql, [$etudiant_code]);
    }
}
