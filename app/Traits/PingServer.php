<?php

namespace App\Traits;

use App\Models\Settings;
use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\SettingsCont;
use Illuminate\Http\Client\Response;

trait PingServer
{
    protected function apiErrorResponse(string $message, int $status = 503): Response
    {
        return new Response(new Psr7Response(
            $status,
            ['Content-Type' => 'application/json'],
            json_encode([
                'error' => true,
                'message' => $message,
                'data' => [],
            ])
        ));
    }

    protected function apiMessage(Response $response, string $default = 'Service temporarily unavailable.'): string
    {
        return data_get($response->json(), 'message', $default);
    }

    protected function apiData(Response $response, string $path = 'data', $default = [])
    {
        return data_get($response->json(), $path, $default);
    }

    public function callServer($action, $url, $data = [])
    {
        $sett = SettingsCont::find(1);
        $website = config('app.url') ?: url('/');
        $baseUrl = "https://app.getonlinetrader.pro/api/v1" . $url;

        try {
            return Http::withHeaders([
                'licenseKey' => optional($sett)->purchase_code,
                'websiteUrl' => $website,
                'action' => $action,
            ])->acceptJson()->get($baseUrl, $data);
        } catch (\Throwable $e) {
            Log::warning('callServer request failed.', [
                'action' => $action,
                'url' => $baseUrl,
                'error' => $e->getMessage(),
            ]);

            return $this->apiErrorResponse('The remote service is currently unavailable.');
        }
    }


    public function fetctApi(string $url, array $data = [], string $method = 'GET'): Response
    {
        $settings = Settings::find(1);
        if (!$settings || empty($settings->merchant_key)) {
            return $this->apiErrorResponse('Remote service credentials are not configured.');
        }

        $baseUrl = "https://app.getonlinetrader.pro/api/v1" . $url;

        try {
            if ($method == 'GET') {
                $response = Http::withHeaders([
                    'token' => $settings->merchant_key
                ])->acceptJson()->get($baseUrl, $data);
            }

            if ($method == 'POST') {
                $response = Http::withHeaders([
                    'token' => $settings->merchant_key
                ])->acceptJson()->post($baseUrl, $data);
            }

            if ($method == 'PATCH') {
                $response = Http::withHeaders([
                    'token' => $settings->merchant_key
                ])->acceptJson()->patch($baseUrl, $data);
            }

            if ($method == 'PUT') {
                $response = Http::withHeaders([
                    'token' => $settings->merchant_key
                ])->acceptJson()->put($baseUrl, $data);
            }

            if ($method == "DEL") {
                $response = Http::withHeaders([
                    'token' => $settings->merchant_key
                ])->acceptJson()->delete($baseUrl, $data);
            }

            return $response ?? $this->apiErrorResponse('Unsupported request method.');
        } catch (\Throwable $e) {
            Log::warning('fetctApi request failed.', [
                'url' => $baseUrl,
                'method' => $method,
                'error' => $e->getMessage(),
            ]);

            return $this->apiErrorResponse('The remote service is currently unavailable.');
        }
    }

    public function backWithResponse(Response $response): array
    {
        $info = (object) $response->json();

        if ($response->successful()) {
            if (data_get($info, 'error')) {
                $type = 'message';
            }
            if (!data_get($info, 'error')) {
                $type = 'success';
            }
            $message = data_get($info, 'message', 'Action completed.');
        }

        if ($response->failed()) {
            $type = 'message';
            $message = data_get($info, 'message', 'Service temporarily unavailable.');
        }

        return [
            'type' => $type,
            'message' => $message
        ];
    }
}
