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
        'clients' => $clients,
        'page' => $page,
        'pages' => max(1, (int) ceil($total / $parPage)),
    ]);
}
}