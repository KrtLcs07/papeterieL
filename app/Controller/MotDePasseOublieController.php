<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\Config;
use flight\database\SimplePdo;
use flight\Engine;

class MotDePasseOublieController
{
    /** @var Engine<object> */
    private $app;

    /** @var SimplePdo */
    private $db;

    /** @var Config */
    private $config;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app, SimplePdo $db, Config $config)
    {
        $this->app = $app;
        $this->db = $db;
        $this->config = $config;
    }

    public function demande(): void
    {
        $this->afficherDemande('');
    }

    public function envoyer(): void
    {
        $valeur = $this->app->request()->data->email ?? '';
        $email = is_string($valeur) ? trim($valeur) : '';

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->afficherDemande($email, 'Saisissez une adresse e-mail valide.');
            return;
        }
        $utilisateur = $this->db->fetchRow('SELECT id FROM utilisateurs WHERE email = ?', [$email]);

        if ($utilisateur !== null && isset($utilisateur['id'])) {
            // Point 7 : pas plus de 3 demandes par heure
            $demandes = $this->db->fetchRow(
                'SELECT COUNT(*) AS total FROM reinitialisations_mdp WHERE utilisateur_id = ? AND cree_le > ?',
                [$utilisateur['id'], date('Y-m-d H:i:s', time() - 3600)]
            );

            if ((int) ($demandes['total'] ?? 0) < 3) {
                $this->creerLien((int) $utilisateur['id'], $email);
            }
        }
        $this->afficherDemande('', null, 'Si un compte existe avec cette adresse, un lien de réinitialisation a été envoyé.');
    }
    
    public function emailsSimules(): void
    {
        if (!$this->config->isDebug()) {
            $this->app->halt(404, 'Page introuvable.');
            return;
        }

        $fichier = dirname(__DIR__) . '/log/emails.log';
        $lignes = is_file($fichier) ? (file($fichier, FILE_IGNORE_NEW_LINES) ?: []) : [];
        $emails = [];

        foreach (array_slice(array_reverse($lignes), 0, 5) as $ligne) {
            if (preg_match('/^(.*?) \| À : (.*?) \| Lien : (\S+)$/u', $ligne, $m) === 1) {
                $emails[] = ['date' => $m[1], 'destinataire' => $m[2], 'lien' => $m[3]];
            }
        }

        $this->app->render('auth/emails_simules', ['emails' => $emails]);
    }

        public function formulaire(): void
    {
        $valeur = $this->app->request()->query->jeton ?? '';
        $jeton = is_string($valeur) ? $valeur : '';

        $this->afficherNouveau($jeton, $this->trouverUtilisateur($jeton) !== null);
    }

    public function changer(): void
    {
        $donnees = $this->app->request()->data;
        $jeton = is_string($donnees->jeton) ? $donnees->jeton : '';
        $motDePasse = is_string($donnees->mot_de_passe) ? $donnees->mot_de_passe : '';
        $confirmation = is_string($donnees->confirmation) ? $donnees->confirmation : '';
        $utilisateurId = $this->trouverUtilisateur($jeton);

        if ($utilisateurId === null) {
            $this->afficherNouveau($jeton, false);
            return;
        }
        if (strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
            $this->afficherNouveau($jeton, true, 'Le mot de passe doit contenir entre 8 et 72 caractères.');
            return;
        }
        if ($motDePasse !== $confirmation) {
            $this->afficherNouveau($jeton, true, 'Les deux mots de passe sont différents.');
            return;
        }

        $this->db->runQuery(
            'UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?',
            [password_hash($motDePasse, PASSWORD_DEFAULT), $utilisateurId]
        );
        
        $this->db->runQuery(
            'UPDATE reinitialisations_mdp SET utilise_le = ? WHERE utilisateur_id = ? AND utilise_le IS NULL',
            [date('Y-m-d H:i:s'), $utilisateurId]
        );

        $this->afficherNouveau('', false, null, true);
    }

    private function trouverUtilisateur(string $jeton): ?int
    {
        $demande = $this->db->fetchRow(
            'SELECT utilisateur_id FROM reinitialisations_mdp WHERE jeton_hash = ? AND utilise_le IS NULL AND expire_le > ?',
            [hash('sha256', $jeton), date('Y-m-d H:i:s')]
        );

        return $demande !== null && isset($demande['utilisateur_id']) ? (int) $demande['utilisateur_id'] : null;
    }

    private function afficherNouveau(string $jeton, bool $valide, ?string $erreur = null, bool $succes = false): void
    {
        $this->app->render('auth/reinitialiser', [
            'jeton' => $jeton,
            'valide' => $valide,
            'erreur' => $erreur,
            'succes' => $succes,
        ]);
    }

    private function creerLien(int $utilisateurId, string $email): void
    {
        // Point 2 : jeton aléatoire, valable 30 minutes (seule son empreinte est stockée)
        $jeton = bin2hex(random_bytes(32));
        $this->db->runQuery(
            'INSERT INTO reinitialisations_mdp (utilisateur_id, jeton_hash, expire_le, cree_le) VALUES (?, ?, ?, ?)',
            [$utilisateurId, hash('sha256', $jeton), date('Y-m-d H:i:s', time() + 1800), date('Y-m-d H:i:s')]
        );

        // Point 3 : envoi simulé, le lien est écrit dans un fichier
        $lien = 'http://localhost:8000/reinitialiser?jeton=' . $jeton;
        file_put_contents(
            dirname(__DIR__) . '/log/emails.log',
            date('Y-m-d H:i:s') . " | À : $email | Lien : $lien" . PHP_EOL,
            FILE_APPEND
        );
    }
    private function afficherDemande(string $email, ?string $erreur = null, ?string $message = null): void
    {
        $this->app->render('auth/mot_de_passe_oublie', [
            'email' => $email,
            'erreur' => $erreur,
            'message' => $message,
            'mode_test' => $this->config->isDebug(),
        ]);
    }
}