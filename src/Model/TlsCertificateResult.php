<?php
declare(strict_types=1);

namespace Gared\EtherScan\Model;

use DateTimeImmutable;

readonly class TlsCertificateResult
{
    /**
     * @param bool $valid True if the TLS certificate could be verified successfully
     * @param string $host Host that was checked
     * @param int $port Port that was checked
     * @param bool $applicable False if the instance is not served over TLS at all (e.g. plain http)
     * @param list<string> $hostnames All hostnames covered by the certificate (SAN entries + CN)
     * @param ?string $subject Distinguished name of the certificate subject
     * @param ?string $issuer Distinguished name of the certificate issuer
     * @param ?DateTimeImmutable $validFrom Start of the certificate validity period
     * @param ?DateTimeImmutable $validTo End of the certificate validity period
     * @param ?string $fingerprint SHA-256 fingerprint of the certificate
     * @param ?string $error Reason why the certificate is invalid or the check failed
     */
    public function __construct(
        public bool $valid,
        public string $host,
        public int $port,
        public bool $applicable = true,
        public array $hostnames = [],
        public ?string $subject = null,
        public ?string $issuer = null,
        public ?DateTimeImmutable $validFrom = null,
        public ?DateTimeImmutable $validTo = null,
        public ?string $fingerprint = null,
        public ?string $error = null,
    ) {
    }
}