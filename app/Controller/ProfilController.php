<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Utilisateur;
use App\Security\AccessControl;
use App\Utils\ValidationProfil;
use flight\Engine;
use flight\database\SimplePdo;

class ProfilController
{
    private Engine $app;
    private SimplePdo $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function afficher(): void
    {
        $user = AccessControl::currentUser();
        $this->afficherFormulaire([
            'nom' => (string) ($user['nom'] ?? ''),
            'prenom' => (string) ($user['prenom'] ?? ''),
            'email' => (string) ($this->db->fetchRow('SELECT email FROM utilisateurs WHERE id = ?', [$user['id'] ?? 0])['email'] ?? ''),
        ], [], (string) ($this->app->request()->query->succes ?? ''));
    }

    public function enregistrer(): void
    {
        $user = AccessControl::currentUser();
        $id = (int) ($user['id'] ?? 0);

        $r = $this->app->request()->data;
        $donnees = [
            'nom' => trim((string) ($r->nom ?? '')),
            'prenom' => trim((string) ($r->prenom ?? '')),
            'email' => trim((string) ($r->email ?? '')),
        ];

        $erreurs = ValidationProfil::valider($donnees);

        if (!isset($erreurs['email'])) {
            $autre = $this->db->fetchRow(
                'SELECT id FROM utilisateurs WHERE email = ? AND id != ?',
                [$donnees['email'], $id]
            );
            if ($autre !== null) {
                $erreurs['email'] = 'Cet e-mail est déjà utilisé.';
            }
        }

        if ($erreurs !== []) {
            $this->afficherFormulaire($donnees, $erreurs, '');
            return;
        }

        $utilisateur = new Utilisateur($this->db);
        $utilisateur->find($id);
        if (!$utilisateur->isHydrated()) {
            $this->app->halt(404, 'Utilisateur introuvable');
            return;
        }

        $emailChange = $donnees['email'] !== $utilisateur->email;

        // L'e-mail n'est pas modifié ici : l'ancien reste jusqu'à la confirmation
        $utilisateur->nom = $donnees['nom'];
        $utilisateur->prenom = $donnees['prenom'];
        $utilisateur->save();

        $_SESSION['user']['nom'] = $donnees['nom'];
        $_SESSION['user']['prenom'] = $donnees['prenom'];

        if ($emailChange) {
            (new \App\Utils\VerificationEmail($this->db))->envoyer($id, $donnees['email']);
            $this->app->redirect('/profil?succes=email');
            return;
        }

        $this->app->redirect('/profil?succes=modifie');
    }

    public function changerMotDePasse(): void
    {
        $user = AccessControl::currentUser();
        $id = (int) ($user['id'] ?? 0);

        $utilisateur = new Utilisateur($this->db);
        $utilisateur->find($id);
        if (!$utilisateur->isHydrated()) {
            $this->app->halt(404, 'Utilisateur introuvable');
            return;
        }

        $r = $this->app->request()->data;
        $donnees = [
            'ancien' => (string) ($r->ancien ?? ''),
            'nouveau' => (string) ($r->nouveau ?? ''),
            'confirmation' => (string) ($r->confirmation ?? ''),
        ];

        $erreurs = ValidationProfil::validerMotDePasse($donnees, $utilisateur->mot_de_passe);

        if ($erreurs !== []) {
            $this->afficherFormulaire([
                'nom' => (string) ($user['nom'] ?? ''),
                'prenom' => (string) ($user['prenom'] ?? ''),
                'email' => (string) ($user['email'] ?? ''),
            ], [], '', $erreurs);
            return;
        }

        $utilisateur->mot_de_passe = password_hash($donnees['nouveau'], PASSWORD_DEFAULT);
        $utilisateur->save();

        session_regenerate_id(true);

        $this->app->redirect('/profil?succes=mdp');
    }

    /**
     * @param array<string,string> $donnees
     * @param array<string,string> $erreurs
     * @param array<string,string> $erreursMdp
     */
    private function afficherFormulaire(array $donnees, array $erreurs, string $succes, array $erreursMdp = []): void
    {
        $this->app->render('profil/formulaire', [
            'profil' => $donnees,
            'erreurs' => $erreurs,
            'erreurs_mdp' => $erreursMdp,
            'succes' => $succes,
        ]);
    }
}
