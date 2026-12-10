<?php
namespace App\Controller;


use App\Model\Utilisateur;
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
        $this->afficherLogin('');
    }

    private function afficherLogin(string $email, string $error = '', string $message = ''): void
    {
        $this->app->render('auth/login', [
            'email' => $email,
            'error' => $error,
            'message' => $message,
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
        $user = $userModel->eq('email', $email)->first();
        if (!$user->isHydrated() || !password_verify($password, $user->mot_de_passe)) {
            $this->afficherLogin($email, 'Email ou mot de passe incorrect.');
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $user->id,
            'nom' => $user->nom,
            'prenom' => $user->prenom,
            'email' => $user->email,
            'role' => $user->role,
        ];

        $this->app->redirect($user->role === 'manager' ? '/commandes' : '/clients');
    }

    public function register(): void
    {
        $this->afficherRegister('', '', '');
    }

    private function afficherRegister(string $email, string $error = '', string $message = ''): void
    {
        $this->app->render('auth/register', [
            'email' => $email,
            'error' => $error,
            'message' => $message,
        ]);
    }

    public function doRegister(): void
    {
        $email = $this->app->request()->data->email ?? '';
        $password = $this->app->request()->data->password ?? '';
        $nom = $this->app->request()->data->nom ?? '';
        $prenom = $this->app->request()->data->prenom ?? '';

        if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
            $this->afficherRegister($email, 'Veuillez remplir tous les champs.');
            return;
        }

        $userModel = new Utilisateur($this->db);
        /** @var Utilisateur $existingUser */
        $existingUser = $userModel->eq('email', $email)->first();
        if ($existingUser->isHydrated()) {
            $this->afficherRegister($email, 'Cet email est déjà utilisé.');
            return;
        }

        $newUser = new Utilisateur($this->db);
        $newUser->nom = $nom;
        $newUser->prenom = $prenom;
        $newUser->email = $email;
        $newUser->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        $newUser->role = 'utilisateur';
        $newUser->insert();

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $newUser->id,
            'nom' => $newUser->nom,
            'prenom' => $newUser->prenom,
            'email' => $newUser->email,
            'role' => $newUser->role,
        ];

        $this->app->redirect('/clients');
    }

    public function logout() : void
    {
        $submittedToken = $this->app->request()->data->logout_csrf_token ?? null;
        $expectedToken = $_SESSION['logout_csrf_token'] ?? null;

        if (
            !is_string($submittedToken)
            || !is_string($expectedToken)
            || !hash_equals($expectedToken, $submittedToken)
        ) {
            $this->app->halt(403, 'Jeton de déconnexion invalide.');
            return;
        }

        session_destroy();
        $this->app->redirect('/login');
    }
}