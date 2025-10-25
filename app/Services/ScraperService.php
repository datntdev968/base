<?php

namespace App\Services;

use GuzzleHttp\Client;

class ScraperService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function scrapeProduct($url)
    {
        $crawler = $this->client->request('GET', $url);

        $data = [
            'title' => $crawler->filter('h1.product-title')->text(),
            'price' => $crawler->filter('.product-price')->text(),
            'image' => $crawler->filter('.product-image img')->attr('src'),
            'description' => $crawler->filter('.product-description')->text(),
        ];

        return $data;
    }
}
