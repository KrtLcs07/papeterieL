<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Middleware\AntiDoublonMiddleware;
use flight\Engine;
use PHPUnit\Framework\TestCase;

class AntiDoublonMiddlewareTest extends TestCase
{
    /**
     * @runInSeparateProcess
     * @preserveGlobalState disabled
     */
    public function testLeMemeFormulaireEstRefuseLaDeuxiemeFois(): void
    {
        session_start();
        $_SESSION = [];

        $request = (object) ['data' => (object) ['envoi_id' => 'abc']];
        $app = $this->getMockBuilder(Engine::class)
            ->disableOriginalConstructor()
            ->addMethods(['request', 'halt'])
            ->getMock();
        $app->method('request')->willReturn($request);
        $app->expects($this->once())->method('halt')->with(409);

        $middleware = new AntiDoublonMiddleware($app);
        $middleware->before([]);
        $middleware->before([]);
    }
}
