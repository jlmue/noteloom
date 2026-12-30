<?php

namespace App\Support;

use Illuminate\Log\Logger;
use Monolog\Handler\AbstractHandler;
use Monolog\Handler\FilterHandler;
use Monolog\Handler\HandlerInterface;
use Monolog\Logger as MonologLogger;

/**
 * Makes a log channel write only the records of its own level, not the more urgent ones too.
 */
class LimitLogHandlersToOwnLevel
{
    public function __invoke(Logger $logger): void
    {
        $monolog = $logger->getLogger();

        if (! $monolog instanceof MonologLogger) {
            return;
        }

        $monolog->setHandlers(array_map(
            fn (HandlerInterface $handler): HandlerInterface => $handler instanceof AbstractHandler
                ? new FilterHandler($handler, $handler->getLevel(), $handler->getLevel())
                : $handler,
            $monolog->getHandlers(),
        ));
    }
}
