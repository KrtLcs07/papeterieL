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
use Throwable;

class CommandeController
{
    private const STATUTS = [
        'brouillon' => 'Brouillon',
        'validee' => 'Validée',
        'livree' => 'Livrée',
        'annulee' => 'Annulée',
    ];

    /** @var Engine */
    private $app;

    /** @var SimplePdo */
    private $db;

    /**
     * @param Engine $app
     */
    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function index(): void
    {
        $commandes = (new Commande($this->db))
            ->isNull('date_suppression')
            ->orderByColumn('date_commande', 'DESC')
            ->findAll();

        $this->app->render('commandes/index', [
            'commandes' => array_map(
                static function (ActiveRecord $commande): array {
                    return $commande->toArray();
                },
                $commandes
            ),
            'statuts' => self::STATUTS,
        ]);
    }

    public function detail(string $id): void
    {
        $commande = new Commande($this->db);
        $commande->find((int) $id);
        if (!$commande->isHydrated() || $commande->date_suppression !== null) {
            $this->app->halt(404, 'Commande introuvable.');
            return;
        }

        $details = $this->detailsCommande($commande);

        $this->app->render('commandes/detail', [
            'commande' => $commande->toArray(),
            'client' => $details['client'],
            'lignes' => $details['lignes'],
            'statuts' => self::STATUTS,
            'csrf_token' => $this->jetonCsrf(),
            'succes' => (string) ($this->app->request()->query->succes ?? ''),
        ]);
    }

    public function confirmationUtilisateur(string $id): void
    {
        $user = $_SESSION['user'] ?? null;
        $userId = is_array($user) ? $this->entierPositif($user['id'] ?? null) : null;
        if ($userId === null || ($user['role'] ?? '') !== 'utilisateur') {
            $this->app->halt(403, 'Cette page est réservée à l’utilisateur qui a créé la commande.');
            return;
        }

        $commande = new Commande($this->db);
        $commande->find((int) $id);
        if (!$commande->isHydrated() || $commande->date_suppression !== null) {
            $this->app->halt(404, 'Commande introuvable.');
            return;
        }
        if ((int) $commande->id_utilisateur !== $userId) {
            $this->app->halt(403, 'Vous ne pouvez pas consulter cette commande.');
            return;
        }

        $details = $this->detailsCommande($commande);
        $this->app->render('commandes/confirmation', [
            'commande' => $commande->toArray(),
            'client' => $details['client'],
            'lignes' => $details['lignes'],
            'statuts' => self::STATUTS,
            'csrf_token' => $this->jetonCsrf(),
            'succes' => (string) ($this->app->request()->query->succes ?? ''),
        ]);
    }

    public function deciderUtilisateur(string $id): void
    {
        $user = $_SESSION['user'] ?? null;
        $userId = is_array($user) ? $this->entierPositif($user['id'] ?? null) : null;
        if ($userId === null || ($user['role'] ?? '') !== 'utilisateur') {
            $this->app->halt(403, 'Cette action est réservée aux utilisateurs.');
            return;
        }

        $request = $this->app->request()->data;
        if (!$this->jetonCsrfValide($request->csrf_token ?? null)) {
            $this->app->halt(403, 'Le formulaire a expiré. Rechargez la page et réessayez.');
            return;
        }

        $statut = $this->valeurFormulaire($request->statut ?? '');
        if (!in_array($statut, ['validee', 'annulee'], true)) {
            $this->app->halt(422, 'Choix de statut invalide.');
            return;
        }

        $commande = new Commande($this->db);
        $commande->find((int) $id);
        if (!$commande->isHydrated() || $commande->date_suppression !== null) {
            $this->app->halt(404, 'Commande introuvable.');
            return;
        }
        if ((int) $commande->id_utilisateur !== $userId) {
            $this->app->halt(403, 'Vous ne pouvez pas modifier cette commande.');
            return;
        }
        if ($commande->statut !== 'brouillon') {
            $this->app->halt(409, 'Cette commande a déjà été traitée.');
            return;
        }

        $commande->statut = $statut;
        $commande->save();
        $this->app->redirect('/commandes/' . (int) $id . '/confirmation?succes=statut');
    }

    public function changerStatut(string $id): void
    {
        $request = $this->app->request()->data;
        if (!$this->jetonCsrfValide($request->csrf_token ?? null)) {
            $this->app->halt(403, 'Le formulaire a expiré. Rechargez la page et réessayez.');
            return;
        }

        $statut = $this->valeurFormulaire($request->statut ?? '');
        if (!array_key_exists($statut, self::STATUTS)) {
            $this->app->halt(422, 'Statut de commande invalide.');
            return;
        }

        $commande = new Commande($this->db);
        $commande->find((int) $id);
        if (!$commande->isHydrated() || $commande->date_suppression !== null) {
            $this->app->halt(404, 'Commande introuvable.');
            return;
        }

        $commande->statut = $statut;
        $commande->save();
        $this->app->redirect('/commandes/' . (int) $id . '?succes=statut');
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
        $user = $_SESSION['user'] ?? null;
        $userId = is_array($user) ? $this->entierPositif($user['id'] ?? null) : null;

        if ($userId === null) {
            $this->app->halt(403, 'Session utilisateur invalide.');
            return;
        }

        $lignesSaisies = $request->lignes ?? [];
        $lignesFormulaire = $this->normaliserLignes($lignesSaisies);
        $clientSaisi = $request->id_client ?? '';
        $selectedClient = $clientSaisi === '' ? null : $this->entierPositif($clientSaisi);
        $erreurs = [];

        if (!$this->jetonCsrfValide($request->csrf_token ?? null)) {
            $this->app->response()->status(403);
            $erreurs['csrf'] = 'Le formulaire a expiré. Veuillez le vérifier et le renvoyer.';
            $this->afficherFormulaire($erreurs, $selectedClient, $lignesFormulaire);
            return;
        }

        if ($clientSaisi !== '' && $selectedClient === null) {
            $erreurs['client'] = 'Le client sélectionné est invalide.';
        } elseif ($selectedClient !== null) {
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

        if (($user['role'] ?? '') === 'manager') {
            $this->app->redirect('/commandes/' . (int) $commande->id . '?succes=cree');
            return;
        }

        $this->app->redirect('/commandes/' . (int) $commande->id . '/confirmation?succes=cree');
    }

    /**
     * @return array{
     *     client: array<string, mixed>|null,
     *     lignes: array<int, array{produit_nom: string, quantite: int, prix_unitaire: float, sous_total: float}>
     * }
     */
    private function detailsCommande(Commande $commande): array
    {
        $client = null;
        if ($commande->id_client !== null) {
            $clientModel = new Client($this->db);
            $clientModel->find((int) $commande->id_client);
            if ($clientModel->isHydrated()) {
                $client = $clientModel->toArray();
            }
        }

        $lignesCommande = (new LigneCommande($this->db))
            ->eq('id_commande', (int) $commande->id)
            ->findAll();
        $lignes = [];
        foreach ($lignesCommande as $ligneCommande) {
            $ligne = $ligneCommande->toArray();
            $produit = new Produit($this->db);
            $produit->find((int) ($ligne['id_produit'] ?? 0));
            $produitDonnees = $produit->toArray();
            $quantite = (int) ($ligne['quantite'] ?? 0);
            $prixUnitaire = (float) ($ligne['prix_unitaire'] ?? 0);
            $lignes[] = [
                'produit_nom' => $produit->isHydrated()
                    ? (string) ($produitDonnees['nom'] ?? '')
                    : 'Produit introuvable',
                'quantite' => $quantite,
                'prix_unitaire' => $prixUnitaire,
                'sous_total' => $quantite * $prixUnitaire,
            ];
        }

        return [
            'client' => $client,
            'lignes' => $lignes,
        ];
    }

    /**
     * @param array<string, string> $erreurs
     * @param array<int, array{id_produit: string, quantite: string}> $lignes
     */
    private function afficherFormulaire(
        array $erreurs,
        ?int $selectedClient,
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
            'role' => is_array($_SESSION['user'] ?? null) ? ($_SESSION['user']['role'] ?? '') : '',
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
        $jeton = $_SESSION['commande_csrf_token'] ?? '';
        if (!is_string($jeton) || $jeton === '') {
            $jeton = bin2hex(random_bytes(32));
            $_SESSION['commande_csrf_token'] = $jeton;
        }

        return $jeton;
    }

    private function jetonCsrfValide(mixed $jeton): bool
    {
        $jetonAttendu = $_SESSION['commande_csrf_token'] ?? null;

        return is_string($jeton)
            && is_string($jetonAttendu)
            && $jetonAttendu !== ''
            && hash_equals($jetonAttendu, $jeton);
    }
}
