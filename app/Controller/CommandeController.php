<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Client;
use App\Model\Commande;
use App\Model\LigneCommande;
use App\Model\Produit;
use flight\ActiveRecord;
use flight\database\SimplePdo;
use flight\Engine;
use flight\Session;
use Throwable;

class CommandeController
{
    /** @var Engine */
    private $app;

    /** @var SimplePdo */
    private $db;

    /** @var Session */
    private $session;

    /**
     * @param Engine $app
     */
    public function __construct(Engine $app, SimplePdo $db, Session $session)
    {
        $this->app = $app;
        $this->db = $db;
        $this->session = $session;
    }

    public function creer(): void
    {
        $this->afficherFormulaire(
            [],
            0,
            [['id_produit' => '', 'quantite' => '1']],
            (string) ($this->app->request()->query->succes ?? '')
        );
    }

    public function enregistrer(): void
    {
        $request = $this->app->request()->data;
        $user = $this->session->get('user');
        $userId = is_array($user) ? $this->entierPositif($user['id'] ?? null) : null;

        if ($userId === null) {
            $this->app->halt(403, 'Session utilisateur invalide.');
            return;
        }

        $lignesSaisies = $request->lignes ?? [];
        $lignesFormulaire = $this->normaliserLignes($lignesSaisies);
        $selectedClient = $this->entierPositif($request->id_client ?? null) ?? 0;
        $erreurs = [];

        if (!$this->jetonCsrfValide($request->csrf_token ?? null)) {
            $this->app->response()->status(403);
            $erreurs['csrf'] = 'Le formulaire a expiré. Veuillez le vérifier et le renvoyer.';
            $this->afficherFormulaire($erreurs, $selectedClient, $lignesFormulaire);
            return;
        }

        if ($selectedClient < 1) {
            $erreurs['client'] = 'Veuillez choisir un client.';
        } else {
            $client = new Client($this->db);
            $client->find($selectedClient);
            if (!$client->isHydrated() || $client->date_suppression !== null) {
                $erreurs['client'] = 'Le client sélectionné est introuvable.';
            }
        }

        if (!is_array($lignesSaisies)) {
            $erreurs['lignes'] = 'Les lignes de commande sont invalides.';
        }

        /** @var array<int, array{id_produit: int, quantite: int, prix_unitaire: float}> $lignesCommande */
        $lignesCommande = [];
        foreach ($lignesFormulaire as $ligne) {
            if ($ligne['id_produit'] === '' && $ligne['quantite'] === '') {
                continue;
            }

            $idProduit = $this->entierPositif($ligne['id_produit']);
            $quantite = $this->entierPositif($ligne['quantite']);
            if ($idProduit === null || $quantite === null) {
                $erreurs['lignes'] = 'Chaque ligne doit avoir un produit et une quantité entière supérieure à zéro.';
                continue;
            }

            $produit = new Produit($this->db);
            $produit->find($idProduit);
            if (!$produit->isHydrated() || $produit->date_suppression !== null) {
                $erreurs['lignes'] = 'Un des produits sélectionnés est introuvable.';
                continue;
            }

            $lignesCommande[] = [
                'id_produit' => $idProduit,
                'quantite' => $quantite,
                'prix_unitaire' => (float) $produit->prix,
            ];
        }

        if ($lignesCommande === []) {
            $erreurs['lignes'] = 'Ajoutez au moins une ligne avec un produit et une quantité valide.';
        }

        if ($erreurs !== []) {
            $this->app->response()->status(422);
            $this->afficherFormulaire($erreurs, $selectedClient, $lignesFormulaire);
            return;
        }

        $total = 0.0;
        foreach ($lignesCommande as $ligne) {
            $total += $ligne['prix_unitaire'] * $ligne['quantite'];
        }

        $this->db->beginTransaction();
        try {
            $commande = new Commande($this->db);
            $commande->id_client = $selectedClient;
            $commande->id_utilisateur = $userId;
            $commande->total = round($total, 2);
            $commande->insert();

            foreach ($lignesCommande as $ligne) {
                $ligneCommande = new LigneCommande($this->db);
                $ligneCommande->id_commande = (int) $commande->id;
                $ligneCommande->id_produit = $ligne['id_produit'];
                $ligneCommande->quantite = $ligne['quantite'];
                $ligneCommande->prix_unitaire = $ligne['prix_unitaire'];
                $ligneCommande->insert();
            }

            $this->db->commit();
        } catch (Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }

        $this->app->redirect('/commandes/creer?succes=cree');
    }

    /**
     * @param array<string, string> $erreurs
     * @param array<int, array{id_produit: string, quantite: string}> $lignes
     */
    private function afficherFormulaire(
        array $erreurs,
        int $selectedClient,
        array $lignes,
        string $succes = ''
    ): void {
        /** @var array<int, Client> $clients */
        $clients = (new Client($this->db))
            ->isNull('date_suppression')
            ->orderByColumn('nom')
            ->findAll();

        /** @var array<int, Produit> $produits */
        $produits = (new Produit($this->db))
            ->isNull('date_suppression')
            ->orderByColumn('nom')
            ->findAll();

        $this->app->render('commandes/creer', [
            'clients' => array_map(
                static function (ActiveRecord $client): array {
                    return $client->toArray();
                },
                $clients
            ),
            'produits' => array_map(
                static function (ActiveRecord $produit): array {
                    return $produit->toArray();
                },
                $produits
            ),
            'erreurs' => $erreurs,
            'selected_client' => $selectedClient,
            'lignes' => $lignes !== [] ? $lignes : [['id_produit' => '', 'quantite' => '1']],
            'csrf_token' => $this->jetonCsrf(),
            'succes' => $succes,
        ]);
    }

    /**
     * @return array<int, array{id_produit: string, quantite: string}>
     */
    private function normaliserLignes(mixed $lignes): array
    {
        if (!is_array($lignes)) {
            return [['id_produit' => '', 'quantite' => '1']];
        }

        $lignesFormulaire = [];
        foreach ($lignes as $ligne) {
            if (!is_array($ligne)) {
                continue;
            }

            $lignesFormulaire[] = [
                'id_produit' => $this->valeurFormulaire($ligne['id_produit'] ?? ''),
                'quantite' => $this->valeurFormulaire($ligne['quantite'] ?? ''),
            ];
        }

        return $lignesFormulaire;
    }

    private function valeurFormulaire(mixed $valeur): string
    {
        return is_scalar($valeur) ? (string) $valeur : '';
    }

    private function entierPositif(mixed $valeur): ?int
    {
        if (!is_int($valeur) && !is_string($valeur)) {
            return null;
        }

        $entier = filter_var($valeur, FILTER_VALIDATE_INT);
        return $entier !== false && $entier > 0 ? $entier : null;
    }

    private function jetonCsrf(): string
    {
        $jeton = $this->session->get('commande_csrf_token');
        if (!is_string($jeton) || $jeton === '') {
            $jeton = bin2hex(random_bytes(32));
            $this->session->set('commande_csrf_token', $jeton);
        }

        return $jeton;
    }

    private function jetonCsrfValide(mixed $jeton): bool
    {
        $jetonAttendu = $this->session->get('commande_csrf_token');

        return is_string($jeton)
            && is_string($jetonAttendu)
            && $jetonAttendu !== ''
            && hash_equals($jetonAttendu, $jeton);
    }
}
