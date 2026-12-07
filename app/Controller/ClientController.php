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
        $clients = (new Client($this->db))
            ->isNull('date_suppression')
            ->orderByColumn('id', 'DESC')
            ->findAll();

        $this->app->render('clients/index', [
            'clients' => $clients,
        ]);
    }
}