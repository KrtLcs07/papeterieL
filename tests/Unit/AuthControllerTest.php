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
                    return $data['email'] === 'alice@example.com'
                        && $data['error'] === 'Veuillez remplir tous les champs.'
                        && $data['message'] === '';
                })
            );
        $app->expects($this->never())->method('redirect');

        $db = $this->getMockBuilder(SimplePdo::class)
            ->disableOriginalConstructor()
            ->getMock();

        $controller = new AuthController($app, $db);
        $controller->doRegister();
    }
}
