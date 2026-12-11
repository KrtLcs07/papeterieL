<?php

declare(strict_types=1);

namespace App\Controller;

use flight\database\SimplePdo;
use flight\Engine;

class VerificationEmailController
{
    /** @var Engine<object> */
    private $app;

    /** @var SimplePdo */
    private $db;

    /**
     * @param Engine<object> $app
     */
    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function verifier(): void
    {
        $valeur = $this->app->request()->query->jeton ?? '';
        $jeton = is_string($valeur) ? $valeur : '';

        $demande = $this->db->fetchRow(
            'SELECT utilisateur_id, email FROM verifications_email WHERE jeton_hash = ? AND utilise_le IS NULL AND expire_le > ?',
            [hash('sha256', $jeton), date('Y-m-d H:i:s')]
        );

        if ($demande === null || !isset($demande['utilisateur_id'])) {
            $this->app->render('auth/verification', ['succes' => false]);
            return;
        }

        $this->db->runQuery(
            'UPDATE utilisateurs SET email = ?, email_verifie_le = ? WHERE id = ?',
            [$demande['email'], date('Y-m-d H:i:s'), $demande['utilisateur_id']]
        );
        $this->db->runQuery(
            'UPDATE verifications_email SET utilise_le = ? WHERE utilisateur_id = ? AND utilise_le IS NULL',
            [date('Y-m-d H:i:s'), $demande['utilisateur_id']]
        );

        $this->app->render('auth/verification', ['succes' => true]);
    }

    public function attente(): void
    {
        $this->app->render('auth/attente_verification', ['message' => null]);
    }

    public function renvoyer(): void
    {
        $utilisateur = $this->db->fetchRow(
            'SELECT id, email, email_verifie_le FROM utilisateurs WHERE id = ?',
            [$_SESSION['user']['id'] ?? 0]
        );

        if ($utilisateur === null || !isset($utilisateur['id'])) {
            $this->app->redirect('/login');
            return;
        }

        if (!empty($utilisateur['email_verifie_le'])) {
            $message = 'Votre adresse est déjà vérifiée.';
        } else {
            $envois = $this->db->fetchRow(
                'SELECT COUNT(*) AS total FROM verifications_email WHERE utilisateur_id = ? AND cree_le > ?',
                [$utilisateur['id'], date('Y-m-d H:i:s', time() - 3600)]
            );

            if ((int) ($envois['total'] ?? 0) < 3) {
                (new \App\Utils\VerificationEmail($this->db))->envoyer((int) $utilisateur['id'], (string) $utilisateur['email']);
                $message = 'Un nouveau lien a été envoyé.';
            } else {
                $message = 'Trop de demandes. Réessayez dans une heure.';
            }
        }

        $this->app->render('auth/attente_verification', ['message' => $message]);
    }
}
