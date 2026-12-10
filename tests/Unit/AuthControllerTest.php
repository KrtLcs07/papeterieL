<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Controller\AuthController;
use flight\database\SimplePdo;
use flight\Engine;
use PHPUnit\Framework\TestCase;

class AuthControllerTest extends TestCase
{
    public function testRegistrationValidationRendersErrorAndKeepsEmail(): void
    {
        $request = (object) [
            'data' => (object) [
                'nom' => '',
                'prenom' => 'Alice',
                'email' => 'alice@example.com',
                'password' => 'password',
            ],
        ];

        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'render', 'redirect'])
            ->getMock();

        $app->expects($this->atLeastOnce())
            ->method('request')
            ->willReturn($request);
        $app->expects($this->once())
            ->method('render')
            ->with(
                'auth/register',
                $this->callback(static function (array $data): bool {
                    return $data['nom'] === ''
                        && $data['prenom'] === 'Alice'
                        && $data['email'] === 'alice@example.com'
                        && $data['erreurs']['nom'] === 'Le nom est obligatoire.';
                })
            );
        $app->expects($this->never())->method('redirect');

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->getMock();

        $controller = new AuthController($app, $db);
        $controller->doRegister();
    }

    public function testRegistrationRejectsMalformedEmailAndKeepsOtherFields(): void
    {
        $request = (object) [
            'data' => (object) [
                'nom' => 'Martin',
                'prenom' => 'Alice',
                'email' => 'adresse-invalide',
                'password' => 'password',
            ],
        ];

        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'render'])
            ->getMock();
        $app->method('request')->willReturn($request);
        $app->expects($this->once())
            ->method('render')
            ->with(
                'auth/register',
                $this->callback(static function (array $data): bool {
                    return $data['nom'] === 'Martin'
                        && $data['prenom'] === 'Alice'
                        && $data['email'] === 'adresse-invalide'
                        && $data['erreurs']['email'] === 'Saisissez une adresse e-mail valide.';
                })
            );

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->getMock();
        $db->expects($this->never())->method('runQuery');

        (new AuthController($app, $db))->doRegister();
    }

    public function testLogoutRejectsInvalidCsrfToken(): void
    {
        $previousSession = $_SESSION ?? null;
        $_SESSION = ['logout_csrf_token' => 'expected-token'];

        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request'])
            ->onlyMethods(['_halt'])
            ->getMock();
        $app->expects($this->once())
            ->method('request')
            ->willReturn((object) [
                'data' => (object) ['logout_csrf_token' => 'invalid-token'],
            ]);
        $app->expects($this->once())
            ->method('_halt')
            ->with(403, 'Jeton de déconnexion invalide.');

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->getMock();

        try {
            (new AuthController($app, $db))->logout();
        } finally {
            if ($previousSession === null) {
                unset($_SESSION);
            } else {
                $_SESSION = $previousSession;
            }
        }
    }
}
