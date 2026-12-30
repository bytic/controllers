<?php

// Not strict_types: route parameters are strings, and an action can ask for an int, as in Symfony.

namespace Nip\Controllers\Traits;

use Nip\Controllers\AbstractController;
use Nip\Controllers\Attributes\NotAnAction;
use Nip\Controllers\Controller;
use Nip\Controllers\ViewController;
use Nip\Dispatcher\Resolver\ClassResolver\NameFormatter;
use Nip\Http\Response\Response;
use Psr\Http\Message\ResponseInterface;
use ReflectionMethod;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Trait ActionCallTrait.
 */
trait ActionCallTrait
{
    protected $action = null;

    /**
     * @param bool $action
     *
     * @return Response|ResponseInterface
     */
    public function dispatchAction($action = false)
    {
        $action = NameFormatter::formatActionName($action);

        return $this->callAction($action);
    }

    /**
     * @param bool  $method
     * @param array $parameters
     *
     * @return ResponseInterface
     */
    public function callAction($method = false, $parameters = [])
    {
        if ($method) {
            if ($this->validAction($method)) {
                $this->setAction($method);

                return $this->catchRedirect(fn () => $this->runAction($method, $parameters));
            } else {
                throw new NotFoundHttpException('Controller method [' . $method . '] not found for ' . static::class);
            }
        }

        throw new NotFoundHttpException('No action specified for ' . static::class);
    }

    /**
     * @param array $parameters
     *
     * @return ResponseInterface|SymfonyResponse
     */
    protected function runAction($method, $parameters = [])
    {
        $this->invokeStage('parseRequest');
        $this->invokeStage('beforeAction');

        $response = \call_user_func_array([$this, $method], $parameters);

        if ($response instanceof ResponseInterface || $response instanceof SymfonyResponse) {
            $this->setResponse($response);
        }

        $this->invokeStage('afterAction');

        // hasResponse() is false for the plain responses of Symfony
        if ($this->hasResponse() || $this->response instanceof SymfonyResponse) {
            return $this->response;
        }

        return $this->getResponse(true);
    }

    /**
     * Tells the kernel if callAction() accepts this method, before it looks at the method's arguments.
     */
    public function acceptsAction(string $method): bool
    {
        return (bool) $this->validAction($method);
    }

    /**
     * Action names can come from the URL. So only public methods written in the
     * controllers of the application are actions, not those of the base controllers,
     * nor those of the traits in this package, nor those marked with #[NotAnAction].
     *
     * @return bool
     */
    protected function validAction($action)
    {
        $action = (string) $action;
        if (str_starts_with($action, '__') || !\in_array($action, get_class_methods($this), true)) {
            return false;
        }

        $method = new ReflectionMethod($this, $action);

        return $method->isPublic()
            && !\in_array(
                $method->getDeclaringClass()->getName(),
                [Controller::class, AbstractController::class, ViewController::class],
                true
            )
            // PHP reports a trait method as declared by the class, but keeps the file of the trait
            && \dirname((string) $method->getFileName()) !== __DIR__
            && [] === $method->getAttributes(NotAnAction::class);
    }

    /**
     * @return string
     */
    public function getAction()
    {
        return $this->action;
    }

    /**
     * @param string $action
     *
     * @return self
     */
    public function setAction($action)
    {
        $this->action = $action;

        return $this;
    }
}
