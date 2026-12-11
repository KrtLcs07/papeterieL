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

    /**
     * @param array<string, string> $erreurs
     */
    private function afficherLogin(string $email, array $erreurs = []): void
    {
        $this->app->render('auth/login', [
            'email' => $email,
            'erreurs' => $erreurs,
        ]);
    }

    public function login():void
    {
        $request = $this->app->request()->data;
        $email = trim($this->valeurFormulaire($request->email ?? ''));
        $password = $this->valeurFormulaire($request->password ?? '');
        $erreurs = [];

        if ($email === '') {
            $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if ($password === '') {
            $erreurs['password'] = 'Le mot de passe est obligatoire.';
        }

        if ($erreurs !== []) {
            $this->afficherLogin($email, $erreurs);
            return;
        }
        
        $userModel = new Utilisateur($this->db);
        $user = $userModel->eq('email', $email)->first();
        if (!$user->isHydrated() || !password_verify($password, $user->mot_de_passe)) {
            (new \App\Utils\Journal($this->db))->ajouter(
                'connexion_echouee',
                'Adresse saisie : ' . $email,
                $user->isHydrated() ? (int) $user->id : null
            );
            $this->afficherLogin($email, [
                'password' => 'Adresse e-mail ou mot de passe incorrect.',
            ]);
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

        $preferences = $this->db->fetchRow(
            'SELECT langue, notifications FROM preferences_utilisateur WHERE utilisateur_id = ?',
            [$user->id]
        );
        $_SESSION['langue'] = $preferences['langue'] ?? 'fr';
        $_SESSION['notifications'] = $preferences['notifications'] ?? 1;

        $this->app->redirect($user->role === 'utilisateur' ? '/commandes/creer' : '/dashboard');
    }

    public function register(): void
    {
        $this->afficherRegister('', '', '');
    }

    /**
     * @param array<string, string> $erreurs
     */
    private function afficherRegister(
        string $nom,
        string $prenom,
        string $email,
        array $erreurs = []
    ): void
    {
        $this->app->render('auth/register', [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'erreurs' => $erreurs,
        ]);
    }

    public function doRegister(): void
    {
        $request = $this->app->request()->data;
        $email = trim($this->valeurFormulaire($request->email ?? ''));
        $password = $this->valeurFormulaire($request->password ?? '');
        $nom = trim($this->valeurFormulaire($request->nom ?? ''));
        $prenom = trim($this->valeurFormulaire($request->prenom ?? ''));
        $erreurs = [];

        if ($nom === '') {
            $erreurs['nom'] = 'Le nom est obligatoire.';
        }
        if ($prenom === '') {
            $erreurs['prenom'] = 'Le prénom est obligatoire.';
        }
        if ($email === '') {
            $erreurs['email'] = 'L’adresse e-mail est obligatoire.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erreurs['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if ($password === '') {
            $erreurs['password'] = 'Le mot de passe est obligatoire.';
        }

        if ($erreurs !== []) {
            $this->afficherRegister($nom, $prenom, $email, $erreurs);
            return;
        }

        $userModel = new Utilisateur($this->db);
        /** @var Utilisateur $existingUser */
        $existingUser = $userModel->eq('email', $email)->first();
        if ($existingUser->isHydrated()) {
            $this->afficherRegister($nom, $prenom, $email, [
                'email' => 'Cette adresse e-mail est déjà utilisée.',
            ]);
            return;
        }

        $newUser = new Utilisateur($this->db);
        $newUser->nom = $nom;
        $newUser->prenom = $prenom;
        $newUser->email = $email;
        $newUser->mot_de_passe = password_hash($password, PASSWORD_DEFAULT);
        $newUser->role = 'utilisateur';
        $newUser->insert();
        (new \App\Utils\VerificationEmail($this->db))->envoyer((int) $newUser->id, $email);

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $newUser->id,
            'nom' => $newUser->nom,
            'prenom' => $newUser->prenom,
            'email' => $newUser->email,
            'role' => $newUser->role,
        ];

        $this->app->redirect('/verification');
    }

    private function valeurFormulaire(mixed $value): string
    {
        return is_scalar($value) ? (string) $value : '';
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