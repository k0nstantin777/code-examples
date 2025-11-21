<?php

declare(strict_types=1);

namespace App\Services\Example1\Http\Middleware;

use App\Services\Example1\Services\EdbApiLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class LogEdbApiRequestMiddleware
{
    public function __construct(
        private EdbApiLogger $logger
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Засекаем время начала выполнения
        $startTime = microtime(true);

        // Выполняем запрос
        $response = $next($request);

        // Вычисляем время выполнения
        $executionTime = microtime(true) - $startTime;

        // Логируем запрос и ответ
        $this->logger->log($request, $response, $executionTime);

        return $response;
    }
}
