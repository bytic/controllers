<?php

declare(strict_types=1);

namespace Nip\Controllers\Traits;

use Nip\Controllers\Exceptions\RedirectException;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Trait NameWorksTrait.
 */
trait RedirectTrait
{
    /**
     * How many actions run inside each other at this moment.
     */
    private static int $runningActions = 0;

    private static ?RedirectException $pendingRedirect = null;

    /**
     * @param string $type
     * @param bool   $name
     */
    protected function flashRedirect($message, $url, $type = 'success', $name = false)
    {
        $name = $name ?: $this->getName();
        app('flash.messages')->add($name, $type, $message);
        $this->redirect($url);
    }

    /**
     * Stops the action and redirects. The kernel sends the response, so the middleware
     * and the listeners of the response run as for any other page.
     *
     * Outside an action, or inside an action called by another one, there is no kernel that
     * waits for this response. Then the header is sent and PHP exits, as in earlier versions.
     *
     * @param null $code
     */
    protected function redirect($url, $code = null)
    {
        $url = (string) $url;
        if (1 === self::$runningActions && '' !== $url) {
            // As with exit, the first redirect wins, also if the action catches the Error
            throw self::$pendingRedirect ??= new RedirectException(
                new RedirectResponse($url, 301 === (int) $code ? 301 : 302)
            );
        }

        switch ($code) {
            case '301':
                header('HTTP/1.1 301 Moved Permanently');
                break;
        }
        header('Location: ' . $url);
        exit;
    }

    /**
     * Runs an action, and returns the response of redirect() if the action calls it.
     */
    private function catchRedirect(\Closure $action): mixed
    {
        ++self::$runningActions;

        try {
            return $action();
        } catch (\Throwable $exception) {
            if (self::$runningActions > 1 || null === self::$pendingRedirect) {
                throw $exception;
            }
        } finally {
            if (0 === --self::$runningActions && null !== self::$pendingRedirect) {
                $response = self::$pendingRedirect->getResponse();
                self::$pendingRedirect = null;

                return $response;
            }
        }
    }
}
