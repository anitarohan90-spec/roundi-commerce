<?php
// app/Support/Http.php
namespace App\Support;

use GuzzleHttp\Client;

class Http
{

    private $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }
    public static function client(array $opts = []): Client
    {
        return new Client(array_merge([
            'timeout' => 15,
            'verify'  => true, // set false only in sandbox if you must
        ], $opts));
    }



    public function withToken($token)
    {
        $this->client->setDefaultOption('headers/Authorization', 'Bearer ' . $token);
        return $this;
    }
}
