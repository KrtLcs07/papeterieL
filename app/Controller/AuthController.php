<?php
namespace App\Controller;

use flight\Engine;
use flight\database\SimplePdo;
class AuthController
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
        $this->app->render('auth/login');
    }
}