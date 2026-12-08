<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Client;
use flight\database\SimplePdo;
use flight\Engine;
use App\Utils\ValidationClient;

class ClientController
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

    public function index(): void
    {
        $parPage = 10;
        $page = max(1, (int) ($this->app->request()->query->page ?? 1));

        $total = (new Client($this->db))
            ->isNull('date_suppression')
            ->count();

        $clients = (new Client($this->db))
            ->isNull('date_suppression')
            ->orderByColumn('id', 'DESC')
            ->limit($parPage)
            ->offset(($page - 1) * $parPage)
            ->findAll();

        $this->app->render('clients/index', [
            'clients' => array_map(function ($c) {
                return $c->toArray();
            }, $clients),
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $parPage)),
            'succes' => $this->app->request()->query->succes ?? '',
        ]);
    }
public function creer(): void
{
    $this->afficherFormulaire('Nouveau client', 'clients', [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'telephone' => '',
        'adresse' => '',
    ], []);
}
public function enregistrer(): void
{
    sleep(1);
    $r = $this->app->request()->data;
    $donnees = [
        'nom' => trim((string) ($r->nom ?? '')),
        'prenom' => trim((string) ($r->prenom ?? '')),
        'email' => trim((string) ($r->email ?? '')),
        'telephone' => trim((string) ($r->telephone ?? '')),
        'adresse' => trim((string) ($r->adresse ?? '')),
    ];

    $erreurs = ValidationClient::valider($donnees);
    if ($erreurs !== []) {
        $this->afficherFormulaire('Nouveau client', 'clients', $donnees, $erreurs);
        return;
    }

    $client = new Client($this->db);
    $client->nom = $donnees['nom'];
    $client->prenom = $donnees['prenom'] !== '' ? $donnees['prenom'] : null;
    $client->email = $donnees['email'] !== '' ? $donnees['email'] : null;
    $client->telephone = $donnees['telephone'] !== '' ? $donnees['telephone'] : null;
    $client->adresse = $donnees['adresse'] !== '' ? $donnees['adresse'] : null;
    $client->insert();

    $this->app->redirect('/clients?succes=ajoute');
    
}
/**
 * @param array<string,string> $donnees
 * @param array<string,string> $erreurs
 */
private function afficherFormulaire(string $titre, string $action, array $donnees, array $erreurs): void
{
    $this->app->render('clients/formulaire', [
        'titre' => $titre,
        'action' => $action,
        'client' => $donnees,
        'erreurs' => $erreurs,
    ]);

}
public function modifier(string $id): void
{
    $client = $this->trouver($id);
    if ($client === null) {
        $this->app->halt(404, 'Client introuvable');
        return;
    }

    $d = $client->toArray();
    $donnees = [
        'nom' => (string) ($d['nom'] ?? ''),
        'prenom' => (string) ($d['prenom'] ?? ''),
        'email' => (string) ($d['email'] ?? ''),
        'telephone' => (string) ($d['telephone'] ?? ''),
        'adresse' => (string) ($d['adresse'] ?? ''),
    ];

    $this->afficherFormulaire('Modifier le client', 'clients/' . (int) $id, $donnees, []);
}

public function mettreAJour(string $id): void
{
    $client = $this->trouver($id);
    if ($client === null) {
        $this->app->halt(404, 'Client introuvable');
        return;
    }

    $r = $this->app->request()->data;
    $donnees = [
        'nom' => trim((string) ($r->nom ?? '')),
        'prenom' => trim((string) ($r->prenom ?? '')),
        'email' => trim((string) ($r->email ?? '')),
        'telephone' => trim((string) ($r->telephone ?? '')),
        'adresse' => trim((string) ($r->adresse ?? '')),
    ];

    $erreurs = ValidationClient::valider($donnees);
    if ($erreurs !== []) {
        $this->afficherFormulaire('Modifier le client', 'clients/' . (int) $id, $donnees, $erreurs);
        return;
    }

    $client->nom = $donnees['nom'];
    $client->prenom = $donnees['prenom'] !== '' ? $donnees['prenom'] : null;
    $client->email = $donnees['email'] !== '' ? $donnees['email'] : null;
    $client->telephone = $donnees['telephone'] !== '' ? $donnees['telephone'] : null;
    $client->adresse = $donnees['adresse'] !== '' ? $donnees['adresse'] : null;
    $client->save();

    $this->app->redirect('/clients/' . (int) $id . '?succes=modifie');
}
public function confirmerSuppression(string $id): void
{
    $client = $this->trouver($id);
    if ($client === null) {
        $this->app->halt(404, 'Client introuvable');
        return;
    }

    $this->app->render('clients/suppression', [
        'client' => $client->toArray(),
    ]);
}

public function supprimer(string $id): void
{
    $client = $this->trouver($id);
    if ($client === null) {
        $this->app->halt(404, 'Client introuvable');
        return;
    }

    $client->date_suppression = date('Y-m-d H:i:s');
    $client->save();

    $this->app->redirect('/clients?succes=supprime');
}

    public function detail(string $id): void
    {
        $client = $this->trouver($id);
        if ($client === null) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->app->render('clients/detail', [
            'client' => $client->toArray(),
            'succes' => $this->app->request()->query->succes ?? '',
        ]);
    }

    private function trouver(string $id): ?Client
    {
        $client = new Client($this->db);
        $client->find((int) $id);

        if (!$client->isHydrated() || $client->date_suppression !== null) {
            return null;
        }

        return $client;
    }
}