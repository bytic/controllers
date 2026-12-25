<?php

declare(strict_types=1);

namespace Nip\Controllers\Tests\Traits;

use Nip\Controllers\Tests\AbstractTest;
use Nip\Controllers\Tests\Fixtures\Controllers\ActionVisibilityController;
use Nip\Controllers\Tests\Fixtures\Controllers\BaseControllerWithUtilityMethods;
use Nip\Http\Response\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Class ControllerActionCallTest.
 */
class ControllerActionCallTest extends AbstractTest
{
    public function testCallActionEmptyMethod()
    {
        $controller = new BaseControllerWithUtilityMethods();

        self::expectException(\Exception::class);
        $controller->callAction();
    }

    public function testBeforeAndAfterCalls()
    {
        $controller = new BaseControllerWithUtilityMethods();
        $response = $controller->callAction('index');

        self::assertInstanceOf(Response::class, $response);
//        var_dump($response);die();
        self::assertTrue($response->hasHeader('beforeAction'));
        self::assertTrue($response->hasHeader('afterAction'));
    }

    public function testPublicMethodsAreActions()
    {
        foreach (['index', 'inherited'] as $action) {
            $response = (new ActionVisibilityController())->callAction($action);
            self::assertSame($action, (string) $response->getContent());
        }
    }

    public function testOtherMethodsAreNotActions()
    {
        $methods = ['protectedMethod', 'privateMethod', 'getApplication', 'dispatchAction', '__construct', 'missing'];
        foreach ($methods as $method) {
            try {
                (new ActionVisibilityController())->callAction($method);
                self::fail($method . ' was called');
            } catch (NotFoundHttpException $exception) {
                self::assertStringContainsString($method, $exception->getMessage());
            }
        }
    }
}
