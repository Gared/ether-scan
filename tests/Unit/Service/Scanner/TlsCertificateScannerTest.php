<?php
declare(strict_types=1);

namespace Gared\EtherScan\Tests\Unit\Service\Scanner;

use Gared\EtherScan\Model\Config;
use Gared\EtherScan\Model\TlsCertificateResult;
use Gared\EtherScan\Service\Scanner\TlsCertificateScanner;
use Gared\EtherScan\Service\ScannerServiceCallbackInterface;
use PHPUnit\Framework\TestCase;

class TlsCertificateScannerTest extends TestCase
{
    public function testScanHttpOnlyIsNotApplicable(): void
    {
        $callback = $this->createMock(ScannerServiceCallbackInterface::class);
        $callback->expects(self::once())->method('onTlsCertificate')->with(self::callback(function (TlsCertificateResult $result) {
            return $result->valid === false
                && $result->applicable === false
                && $result->host === 'example.com'
                && $result->error !== null;
        }));

        $scanner = new TlsCertificateScanner();
        $scanner->scan(new Config('http://example.com'), $callback);
    }

    public function testScanConnectionFailureIsReported(): void
    {
        $callback = $this->createMock(ScannerServiceCallbackInterface::class);
        $callback->expects(self::once())->method('onTlsCertificate')->with(self::callback(function (TlsCertificateResult $result) {
            return $result->valid === false
                && $result->applicable === true
                && $result->host === '127.0.0.1'
                && $result->port === 1
                && $result->error !== null;
        }));

        $scanner = new TlsCertificateScanner();
        $scanner->scan(new Config('https://127.0.0.1:1', timeout: 2.0), $callback);
    }
}