<?php

declare(strict_types=1);

namespace App\Services\Example1\Services;

use App\Services\Example1\Entities\Models\EdbApiLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Throwable;

final class EdbApiLogger
{
    /**
     * Логирование запроса и ответа API
     */
    public function log(Request $request, mixed $response, float $executionTime): void
    {
        try {
            $logData = $this->prepareLogData($request, $response, $executionTime);

            \transaction(fn () => EdbApiLog::create($logData));
        } catch (Throwable $e) {
            // Логируем ошибку, но не прерываем выполнение
            report($e);
        }
    }

    /**
     * Подготовка данных для логирования
     */
    private function prepareLogData(Request $request, mixed $response, float $executionTime): array
    {
        return [
            'ip_address' => $this->getClientIp($request),
            'user_agent' => $request->userAgent(),
            'client_name' => $this->getClientName($request),
            'ssl_certificate' => $this->getSslCertificate($request),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'headers' => $this->sanitizeHeaders($request->headers->all()),
            'request_data' => $this->sanitizeRequestData($request->all()),
            'response_status' => $this->getResponseStatus($response),
            'response_data' => $this->sanitizeResponseData($response),
            'execution_time' => $executionTime,
            'authenticated_user' => $this->getAuthenticatedUser(),
            'created_at' => Carbon::now(),
        ];
    }

    /**
     * Получение IP адреса клиента
     */
    private function getClientIp(Request $request): string
    {
        return $request->ip() ?? 'unknown';
    }

    /**
     * Получение User-Agent
     */
    private function getClientName(Request $request): ?string
    {
        $userAgent = $request->userAgent();
        if ($userAgent) {
            // Берем первую часть до слеша или пробела
            $parts = preg_split('/[\s\/]/', $userAgent, 2);

            return $parts[0] ?? null;
        }

        return null;
    }

    /**
     * Получение информации о SSL сертификате
     */
    private function getSslCertificate(Request $request): ?string
    {
        // Проверяем наличие клиентского SSL сертификата
        $sslClientCert = $request->server('SSL_CLIENT_CERT');

        if ($sslClientCert) {
            return $sslClientCert;
        }

        // Альтернативные заголовки для SSL информации
        $sslHeaders = [
            'SSL_CLIENT_S_DN',
            'SSL_CLIENT_I_DN',
            'X-SSL-Client-DN',
            'X-SSL-Client-Cert',
        ];

        foreach ($sslHeaders as $header) {
            $value = $request->server($header) ?? $request->header($header);
            if ($value) {
                return $value;
            }
        }

        return null;
    }

    /**
     * Санитизация заголовков (удаление чувствительных данных)
     */
    private function sanitizeHeaders(array $headers): array
    {
        $sensitiveHeaders = [
            'authorization',
            'cookie',
            'x-api-key',
            'x-auth-token',
        ];

        $sanitized = [];

        foreach ($headers as $key => $value) {
            $lowerKey = strtolower($key);

            if (in_array($lowerKey, $sensitiveHeaders, true)) {
                $sanitized[$key] = ['***HIDDEN***'];
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }

    /**
     * Санитизация данных запроса
     */
    private function sanitizeRequestData(array $data): ?array
    {
        if (empty($data)) {
            return null;
        }

        $sensitiveFields = [
            'password',
            'token',
            'secret',
            'api_key',
        ];

        return $this->sanitizeArray($data, $sensitiveFields);
    }

    /**
     * Рекурсивная санитизация массива
     */
    private function sanitizeArray(array $data, array $sensitiveFields): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            $lowerKey = strtolower((string) $key);

            if (in_array($lowerKey, $sensitiveFields, true)) {
                $sanitized[$key] = '***HIDDEN***';
            } elseif (is_array($value)) {
                $sanitized[$key] = $this->sanitizeArray($value, $sensitiveFields);
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }

    /**
     * Получение HTTP статуса ответа
     */
    private function getResponseStatus(mixed $response): ?int
    {
        if (method_exists($response, 'status')) {
            return $response->status();
        }

        if (method_exists($response, 'getStatusCode')) {
            return $response->getStatusCode();
        }

        return null;
    }

    /**
     * Санитизация данных ответа
     */
    private function sanitizeResponseData(mixed $response): ?array
    {
        if (! $response) {
            return null;
        }

        try {
            if (method_exists($response, 'getData')) {
                $data = $response->getData(true);
            } elseif (method_exists($response, 'getContent')) {
                $content = $response->getContent();
                $data = json_decode($content, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    return ['raw_content' => substr($content, 0, 1000)];
                }
            } else {
                return null;
            }

            if (! is_array($data)) {
                return null;
            }

            $sensitiveFields = [
                'password',
                'token',
                'secret',
                'api_key',
            ];

            return $this->sanitizeArray($data, $sensitiveFields);
        } catch (Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * Получение имени аутентифицированного пользователя
     */
    private function getAuthenticatedUser(): ?string
    {
        try {
            $user = Auth::guard('edb')->user();

            if ($user && method_exists($user, 'getAuthIdentifier')) {
                return (string) $user->getAuthIdentifier();
            }

            return null;
        } catch (Throwable $e) {
            return null;
        }
    }
}
