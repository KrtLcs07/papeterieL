<?php
namespace App\Controller;

use flight\Engine;
use flight\database\SimplePdo;
use Utilisateur;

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
        $this->afficherLogin('');
    }

    private function afficherLogin(string $email, string $error = '', string $message = ''): void
    {
        $this->app->render('auth/login', [
            'email' => $email,
            'error' => '',
            'message' => '',
        ]);
    }

    public function login():void
    {
        $email = $this->app->request()->data->email ?? '';
        $password = $this->app->request()->data->password ?? '';

        if (empty($email) || empty($password)) {
            $this->afficherLogin($email, 'Veuillez remplir tous les champs.');
            return;
        }
        
        $userModel = new Utilisateur($this->db);
        /** @var Utilisateur $user */
        $user = $userModel->eq('email', $email)->findOne();
        if (!$user || !password_verify($password, $user->mot_de_passe)) {
            $this->afficherLogin($email, 'Email ou mot de passe incorrect.');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user->id,
            'nom' => $user->nom,
            'prenom' => $user->prenom,
            'email' => $user->email,
        ];

        $this->app->redirect('/clients');
    }

    public function register(): void
    {
        $this->afficherRegister('', '', '');
    }

    private function afficherRegister(string $email, string $error = '', string $message = ''): void
    {
        $this->app->render('auth/register', [
            'email' => $email,
            'error' => '',
            'message' => '',
        ]);
    }
}