<?php
declare(strict_types=1);

namespace Gared\EtherScan\Service\Scanner;

use DateTimeImmutable;
use Gared\EtherScan\Model\Config;
use Gared\EtherScan\Model\TlsCertificateResult;
use Gared\EtherScan\Service\ScannerServiceCallbackInterface;
use OpenSSLCertificate;
use RuntimeException;

readonly class TlsCertificateScanner
{
    public function scan(Config $config, ScannerServiceCallbackInterface $callback): void
    {
        [$host, $port, $scheme] = $this->parseTarget($config->baseUrl);

        if ($scheme === 'http') {
            $callback->onTlsCertificate(new TlsCertificateResult(
                valid: false,
                host: $host,
                port: $port,
                applicable: false,
                error: 'TLS not in use (plain http)',
            ));
            return;
        }

        try {
            $result = $this->fetchCertificate($host, $port, $config->timeout);
        } catch (RuntimeException $e) {
            $callback->onTlsCertificate(new TlsCertificateResult(
                valid: false,
                host: $host,
                port: $port,
                error: $e->getMessage(),
            ));
            return;
        }

        $callback->onTlsCertificate($result);
    }

    /**
     * @return array{0: string, 1: int, 2: string} host, port and scheme (defaults to https)
     */
    private function parseTarget(string $baseUrl): array
    {
        $parts = parse_url($baseUrl);
        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? $baseUrl;
        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);

        return [$host, $port, $scheme];
    }

    /**
     * @throws RuntimeException if the connection or the handshake fails or the certificate can not be parsed
     */
    private function fetchCertificate(string $host, int $port, float $timeout): TlsCertificateResult
    {
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'SNI_enabled' => true,
                'capture_peer_cert' => true,
                'peer_name' => $host,
            ],
        ]);

        $stream = @stream_socket_client(
            'ssl://' . $host . ':' . $port,
            $errno,
            $errstr,
            $timeout,
            STREAM_CLIENT_CONNECT,
            $context,
        );

        if ($stream === false) {
            throw new RuntimeException('TLS connection to ' . $host . ':' . $port . ' failed: ' . $errstr);
        }

        try {
            $params = stream_context_get_params($stream);
            $certificate = $params['options']['ssl']['peer_certificate'] ?? null;
            if (!$certificate instanceof OpenSSLCertificate) {
                throw new RuntimeException('No peer certificate returned for ' . $host . ':' . $port);
            }

            /** @var array<string, mixed>|false $parsed */
            $parsed = openssl_x509_parse($certificate);
            if ($parsed === false) {
                throw new RuntimeException('Could not parse peer certificate for ' . $host . ':' . $port);
            }

            return $this->buildResult($host, $port, $certificate, $parsed);
        } finally {
            fclose($stream);
        }
    }

    /**
     * @param array<string, mixed> $parsed
     */
    private function buildResult(string $host, int $port, OpenSSLCertificate $certificate, array $parsed): TlsCertificateResult
    {
        $validFrom = isset($parsed['validFrom_time_t']) && is_int($parsed['validFrom_time_t'])
            ? new DateTimeImmutable('@' . $parsed['validFrom_time_t'])
            : null;
        $validTo = isset($parsed['validTo_time_t']) && is_int($parsed['validTo_time_t'])
            ? new DateTimeImmutable('@' . $parsed['validTo_time_t'])
            : null;

        $fingerprint = openssl_x509_fingerprint($certificate, 'sha256');

        $subject = $parsed['subject'] ?? null;
        $issuer = $parsed['issuer'] ?? null;

        return new TlsCertificateResult(
            valid: true,
            host: $host,
            port: $port,
            hostnames: $this->extractHostnames($parsed),
            subject: is_string($subject) ? $subject : $this->formatName($subject),
            issuer: is_string($issuer) ? $issuer : $this->formatName($issuer),
            validFrom: $validFrom,
            validTo: $validTo,
            fingerprint: $fingerprint === false ? null : $fingerprint,
        );
    }

    /**
     * @param array<string, mixed> $parsed
     * @return list<string>
     */
    private function extractHostnames(array $parsed): array
    {
        $hostnames = [];

        $san = $parsed['extensions']['subjectAltName'] ?? null;
        if (is_string($san)) {
            foreach (explode(',', $san) as $entry) {
                $entry = trim($entry);
                if (str_starts_with($entry, 'DNS:')) {
                    $name = trim(substr($entry, 4));
                    if ($name !== '' && !in_array($name, $hostnames, true)) {
                        $hostnames[] = $name;
                    }
                }
            }
        }

        $subject = $parsed['subject'] ?? null;
        if (is_array($subject) && isset($subject['CN']) && is_string($subject['CN']) && $subject['CN'] !== '') {
            if (!in_array($subject['CN'], $hostnames, true)) {
                $hostnames[] = $subject['CN'];
            }
        }

        return $hostnames;
    }

    /**
     * @param array<string, string>|null $name
     */
    private function formatName(?array $name): ?string
    {
        if ($name === null || $name === []) {
            return null;
        }

        $parts = [];
        foreach ($name as $key => $value) {
            $parts[] = $key . '=' . $value;
        }

        return implode(', ', $parts);
    }
}