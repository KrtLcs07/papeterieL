<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Client;
use flight\database\SimplePdo;
use flight\Engine;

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
        ]);
    }

    public function detail($id): void
    {
        $client = $this->trouver($id);
        if ($client === null) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->app->render('clients/detail', [
            'client' => $client->toArray(),
        ]);
    }

    private function trouver($id): ?Client
    {
        $client = new Client($this->db);
        $client->find((int) $id);

        if (!$client->isHydrated() || $client->date_suppression !== null) {
            return null;
        }

        return $client;
    }
}