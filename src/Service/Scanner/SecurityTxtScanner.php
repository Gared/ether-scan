<?php
declare(strict_types=1);

namespace Gared\EtherScan\Service\Scanner;

use Gared\EtherScan\Model\Config;
use Gared\EtherScan\Service\ScannerServiceCallbackInterface;
use GuzzleHttp\Client;

readonly class SecurityTxtScanner
{
    public function __construct(
        private Client $client,
    ) {
    }

    public function scan(Config $config, ScannerServiceCallbackInterface $callback): void
    {
        $response = $this->client->get($config->baseUrl . '.well-known/security.txt', [
            'timeout' => $config->timeout,
            'http_errors' => false
        ]);

        if ($response->getStatusCode() !== 200) {
            $callback->onSecurityTxtResult(null);
            return;
        }

        $callback->onSecurityTxtResult($response->getBody()->__toString());
    }
}
