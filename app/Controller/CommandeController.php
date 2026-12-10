<?php

declare(strict_types=1);

namespace App\Controller;

use DateInterval;
use DateTimeImmutable;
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
        $this->afficherListeCommandes(null, true);
    }

    public function brouillonsUtilisateur(): void
    {
        $user = $_SESSION['user'] ?? null;
        $userId = is_array($user) && ($user['role'] ?? '') === 'utilisateur'
            ? $this->entierPositif($user['id'] ?? null)
            : null;

        if ($userId === null) {
            $this->app->halt(403, 'Cette liste est réservée aux utilisateurs.');
            return;
        }

        $this->afficherListeCommandes($userId, false);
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
     * @param int|null $userId Restrict the list to this user's draft orders when set.
     */
    private function afficherListeCommandes(?int $userId, bool $isManager): void
    {
        $request = $this->app->request()->query;
        $search = trim($this->valeurFormulaire($request->q ?? ''));
        if (strlen($search) > 100) {
            $search = substr($search, 0, 100);
        }

        $errors = [];
        $status = '';
        if ($isManager) {
            $requestedStatus = $this->valeurFormulaire($request->statut ?? '');
            if ($requestedStatus !== '' && !array_key_exists($requestedStatus, self::STATUTS)) {
                $errors[] = 'Le statut sélectionné est invalide.';
            } else {
                $status = $requestedStatus;
            }
        }

        $dateFrom = $this->dateFiltre($request->date_debut ?? '', 'date de début', $errors);
        $dateTo = $this->dateFiltre($request->date_fin ?? '', 'date de fin', $errors);
        if ($dateFrom !== null && $dateTo !== null && $dateFrom > $dateTo) {
            $errors[] = 'La date de début doit précéder ou égaler la date de fin.';
            $dateFrom = null;
            $dateTo = null;
        }

        $columns = [
            'id' => 'id',
            'date_commande' => 'date_commande',
            'id_client' => 'id_client',
            'statut' => 'statut',
            'total' => 'total',
        ];
        if ($isManager) {
            $columns['id_utilisateur'] = 'id_utilisateur';
        }

        $sortColumn = $this->valeurFormulaire($request->tri ?? 'date_commande');
        if (!array_key_exists($sortColumn, $columns)) {
            $sortColumn = 'date_commande';
        }
        $sortDirection = strtoupper($this->valeurFormulaire($request->sens ?? 'DESC'));
        if (!in_array($sortDirection, ['ASC', 'DESC'], true)) {
            $sortDirection = 'DESC';
        }

        $query = (new Commande($this->db))->isNull('date_suppression');
        if ($userId !== null) {
            $query->eq('id_utilisateur', $userId)->eq('statut', 'brouillon');
        } elseif ($status !== '') {
            $query->eq('statut', $status);
        }

        if ($search !== '') {
            $searchPattern = '%' . $search . '%';
            $query->startWrap()
                ->like('id', $searchPattern)
                ->like('id_client', $searchPattern, 'OR')
                ->like('statut', $searchPattern, 'OR');
            if ($isManager) {
                $query->like('id_utilisateur', $searchPattern, 'OR');
            }
            $query->endWrap('AND');
        }

        if ($dateFrom !== null) {
            $query->gte('date_commande', $dateFrom . ' 00:00:00');
        }
        if ($dateTo !== null) {
            $dateExclusive = (new DateTimeImmutable($dateTo))
                ->add(new DateInterval('P1D'))
                ->format('Y-m-d');
            $query->lt('date_commande', $dateExclusive . ' 00:00:00');
        }

        $commandes = $query->orderByColumn($columns[$sortColumn], $sortDirection)->findAll();

        $queryFilters = [];
        if ($search !== '') {
            $queryFilters['q'] = $search;
        }
        if ($status !== '') {
            $queryFilters['statut'] = $status;
        }
        if ($dateFrom !== null) {
            $queryFilters['date_debut'] = $dateFrom;
        }
        if ($dateTo !== null) {
            $queryFilters['date_fin'] = $dateTo;
        }

        $listPath = $isManager ? 'commandes' : 'commandes/mes-brouillons';
        $sortUrls = [];
        foreach ($columns as $column => $databaseColumn) {
            $params = $queryFilters;
            $params['tri'] = $column;
            $params['sens'] = $sortColumn === $column && $sortDirection === 'ASC' ? 'DESC' : 'ASC';
            $sortUrls[$column] = $listPath . '?' . http_build_query($params);
        }

        $this->app->render('commandes/index', [
            'commandes' => array_map(
                static function (ActiveRecord $commande): array {
                    return $commande->toArray();
                },
                $commandes
            ),
            'statuts' => self::STATUTS,
            'is_manager' => $isManager,
            'list_path' => $listPath,
            'sort_column' => $sortColumn,
            'sort_direction' => $sortDirection,
            'sort_urls' => $sortUrls,
            'filters' => [
                'q' => $search,
                'statut' => $status,
                'date_debut' => $dateFrom ?? '',
                'date_fin' => $dateTo ?? '',
            ],
            'errors' => $errors,
        ]);
    }

    /**
     * @param array<int, string> $errors
     */
    private function dateFiltre(mixed $value, string $label, array &$errors): ?string
    {
        $date = trim($this->valeurFormulaire($value));
        if ($date === '') {
            return null;
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $parseErrors = DateTimeImmutable::getLastErrors();
        if (
            $parsed === false
            || ($parseErrors !== false && ($parseErrors['warning_count'] > 0 || $parseErrors['error_count'] > 0))
            || $parsed->format('Y-m-d') !== $date
        ) {
            $errors[] = 'La ' . $label . ' est invalide.';
            return null;
        }

        return $date;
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
