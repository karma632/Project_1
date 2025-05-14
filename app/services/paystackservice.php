<?php
namespace App\Services;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class PaystackService{
    protected $client;
    protected $secretKey;

    public function __construct()
    {
        $this->client = new Client([
            'base_uri' => 'https://api.paystack.co',
            'headers' => [
                'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
                'Content-Type' => 'application/json',
            ],
            'verify' => false, // okay for local dev
        ]);
        $this->secretKey = config('services.paystack.secret_key');
    }

    public function initializeTransaction(array $data)
    {
        try {
            $response = $this->client->post('/transaction/initialize', [
                'json' => $data,
            ]);

            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return [
                'status' => false,
                'message' => 'Failed to initialize transaction.',
                'error' => $e->getMessage()
            ];
        }
    }

    public function verifyTransaction($reference)
    {
        try {
            $response = $this->client->get("/transaction/verify/{$reference}");
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return [
                'status' => false,
                'message' => 'Failed to verify transaction.',
                'error' => $e->getMessage()
            ];
        }
    }
}