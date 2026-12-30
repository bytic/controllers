<?php

declare(strict_types=1);

namespace Nip\Controllers\Tests\Traits;

use Nip\Controllers\Controller;
use Nip\Controllers\Tests\AbstractTest;
use Nip\Controllers\Tests\Fixtures\Controllers\ActionVisibilityController;
use Nip\Controllers\Tests\Fixtures\Controllers\BaseControllerWithUtilityMethods;
use Nip\Controllers\Tests\Fixtures\Controllers\TraitActionsController;
use Nip\Http\Response\Response;
use Symfony\Component\HttpFoundation\RedirectResponse;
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

    public function testTraitMethods()
    {
        $controller = new TraitActionsController();

        self::assertTrue($controller->isAction('fromTrait'));
        foreach (['helper', 'getView', 'setView', 'populateView', 'setLayout', 'registerViewPaths'] as $method) {
            self::assertFalse($controller->isAction($method), $method);
        }
    }

    public function testPlainSymfonyResponseIsReturned()
    {
        $controller = new class() extends Controller {
            public function index()
            {
                return new RedirectResponse('/other');
            }
        };
        $response = $controller->callAction('index');

        self::assertInstanceOf(RedirectResponse::class, $response);
        self::assertSame('/other', $response->getTargetUrl());
    }

    public function testRouteParametersAreConverted()
    {
        $controller = new class() extends Controller {
            public function show(int $id)
            {
                return new Response((string) ($id + 1));
            }
        };

        self::assertSame('6', $controller->callAction('show', ['5'])->getContent());
    }
}
