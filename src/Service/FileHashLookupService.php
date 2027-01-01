<?php
declare(strict_types=1);

namespace Gared\EtherScan\Service;

use Gared\EtherScan\Model\VersionRange;

class FileHashLookupService
{
    /*
     * THESE VERSION OF ETHERPAD DO NOT EXIST:
     * 2.4.0
     * 1.8.2
     * 1.8.1
     * 1.7.4
     * 1.7.3
     * 1.7.2
     * 1.7.1
     */


    /**
     * @var array<string, array<string, array<string|null>>>
     */
    private const array FILE_HASH_VERSIONS = [
        'static/js/AttributePool.js' => [
            '4edf12f374e005bfa7d0fc6681caa67f' => [null, '1.8.0'],
            '64ac4ec21f716d36d37a4b1a9aa0debe' => ['1.8.3', '1.8.4'],
            '3cd97554c5b0ada9c2970553b1cb0895' => ['1.8.5', '1.8.6'],
            '863cf873612192af5f96a2fdd86edf82' => ['1.8.7', '1.8.7'],
            '3b016b68f81bf91d03f57b7ab560e78d' => ['1.8.8', '1.8.14'],
            '7bfcb69a6bee4bdd500d5a5faae61db8' => ['1.8.15', '1.8.15'],
            '1ab82b2042cc551cf0205166f36fa625' => ['1.8.16', '1.8.18'],
            '27a349df6d68dcc316c63f396b481927' => ['1.9.0', '2.1.0'],
            '24478719e9641726d55b26e97466708b' => ['2.1.1', null],
        ],
        'static/js/attributes.js' => [
            '3b78aa8c55200e09fe709178721c0e30' => ['1.9.0', '2.1.0'],
            '9dbc0d1414a1f4696d66c5b89c3e9abc' => ['2.1.1', null],
        ],
        'static/js/pad_editbar.js' => [
            '34a86fe81588f76b8def068331a11936' => [null, '1.8.0'],
            'c6c1b52cda50e102e645c03f7c8be411' => ['1.8.3', '1.8.3'],
            'f32cc6c8d2f83217531b7d87124dde89' => ['1.8.4', '1.8.4'],
            '6b94182a1d9ee7a2b804f67068fc926f' => ['1.8.5', '1.8.5'],
            'f75bd5a0e98756643ac37f7d619a795b' => ['1.8.6', '1.8.6'],
            '123796e620a3eca47d57346a5186ea3f' => ['1.8.7', '1.8.9'],
            'c8b681fbc13584006f5ec40ef1fc5fd2' => ['1.8.10', '1.8.14'],
            '9f3f1343f7585299bd0dc4e1dcbddff9' => ['1.8.14', '1.9.1'],
            '4f7669997ae0cbb5d9fc502b79cb2b50' => ['1.9.2', '1.9.2'],
            'd9d3f04a6b532773d02f463e2df34306' => ['1.9.3', '2.1.0'],
            '33c2045f954bce58d7f5ac17aa1d7f04' => ['2.1.1', null],
        ],
        'static/js/pad.js' => [
            'e8a320953f1947cf31cf2a8546bd59dd' => [null, '1.7.5'],
            'c0d22189c3497e2da29607f5cb6f47b1' => [null, '1.8.0'],
            '1904f2b800ef8ffcfef636e39409bfe9' => ['1.8.3', '1.8.3'],
            'f917bf95a0593b8cf6c316caf782a547' => ['1.8.4', '1.8.4'],
            'a723ea05d351a4684d1649370a177d75' => ['1.8.5', '1.8.5'],
            'b5b12aa4c4f5bb18732603205d426df4' => ['1.8.6', '1.8.6'],
            '162ea8ae452fedc68342a88bb0733b50' => ['1.8.7', '1.8.7'],
            'db97938a124442df74a8eeb78a3aea8c' => ['1.8.8', '1.8.9'],
            '340213c84571e261b7d4663367594bf6' => ['1.8.10', '1.8.12'],
            '44d1204499568a291876a24b6f338cc4' => ['1.8.13', '1.8.13'],
            '45ef5d43ac1a11d0ed4116f12c2a2546' => ['1.8.14', '1.8.14'],
            'dce60717b0ef09120279b66073944b29' => ['1.8.16', '1.8.18'],
            '4a9a47f791c40d794e7293d90ac571bf' => ['1.9.0', '1.9.1'],
            'a0625d1d18451d7ac8c0cca439f00a08' => ['1.9.2', '1.9.7'],
            'c643215708e10eea297d27e9b2f764f0' => ['2.0.0', '2.0.2'],
            'b022b626a88d09c7b9f0ab27b34eaa82' => ['2.0.3', '2.1.0'],
            'd9be661d2b7120ffbb06797c66a7a3d7' => ['2.1.1', '2.1.1'],
            '5ed224a48ab04f1436f77372be2bfb4e' => ['2.2.2', '2.2.2'],
        ],
        'static/js/pad_utils.js' => [
            'e807f5a0eda9d82a6ecb695afa8a45cb' => ['1.6.5', '1.8.0'],
            'a7072962ca5031754c382373fc6fceb9' => [null, '1.8.0'],
            'da1ffbda8e0cf83820559e829b259de9' => ['1.8.3', '1.8.3'],
            'd7ef66be49dd94a1a10562fe83e1f2de' => ['1.8.4', '1.8.4'],
            '0a3c87bd3bd94c0cdcb634f089a7caa0' => ['1.8.5', '1.8.6'],
            '78ae97c31f5a713f34541d388792aaae' => ['1.8.7', '1.8.13'],
            '9647a4bd4fe93c2d931e4a13e67ce9f1' => ['1.8.14', '1.8.14'],
            'ba36ceb4b40845de8545334caca02163' => ['1.8.15', '1.8.18'],
            '3e44cb62ef2a60779e8a3684f8f0a905' => ['1.9.0', '1.9.0'],
            'fc1965c84113e78fb5b29b68c8fc84f8' => ['1.9.1', '1.9.1'],
            'e1d8c5fc1e4fcfe28b527828543a4729' => ['1.9.2', '2.1.0'],
            '96fd880e3e348fe4b45170b7c750a0b1' => ['2.1.1', '2.1.1'],
            'a9aa5b16c8e3ff79933156220cb87dbf' => ['2.2.2', '2.2.2'],
        ],
        'static/css/pad.css' => [
            'e5358cdcd7fd5ca0cf78f8a086f38e37' => [null, '1.7.5'],
            'fa9b86351b6a5b065fc4d7d48eebdb68' => ['1.8.0', '1.8.0'],
            'ed59aa9608076088d4efa64537531b9e' => ['1.8.3', '1.8.3'],
            '1de9d71d9ee597f486ea4a0fe7e2b833' => ['1.8.4', '1.8.4'],
            'fd7747a23a18d33c80ea795e3af546fd' => ['1.8.5', '1.8.6'],
            '56a9cf146fba672ca79f71105e336898' => ['1.8.10', '1.8.12'],
            '04a926d64574997b5b3e377e8220dd25' => ['1.8.16', '1.8.18'],
            '169c79ec1a44c5c45dfce64c0f62c7ef' => ['1.9.0', '1.9.7'],
            '2a37d1ffbd906c905fe7f1b42564caa5' => ['2.0.0', '2.1.0'],
            '8fab111c95434eac9414f0d8ea5d81b8' => ['2.1.1', '2.1.1'],
            '8ae26862f7716d1bada457fdc92bb1d1' => ['2.2.2', '2.3.2'],
            '12ba3a5933f399b882cf847d407c31f0' => ['2.4.1', '2.5.1'],
            '53c72fe8218c95773dcfce173dacb3f6' => ['2.5.2', '2.6.1'],
            '38cff1ae26208862112021f063b361a4' => ['2.7.0', '2.7.1'],
            'f9343476e0a4b6578098536ad5c9ed62' => ['2.7.2', '2.7.2'],
            '9be2a297a0de28ee53a2eb46efa45ac2' => ['2.7.3', '2.7.3'],
            'c844c72dc38ff4fc8da493d2dabb50aa' => ['3.0.0', '3.1.0'],
            '1b787f7a02bf7c3baf15f8decadd9d9e' => ['3.2.0', '3.2.0'],
            'c9f74c129a656b4af12ee21b473cd9e5' => ['3.3.0', '3.3.1'],
            'd34be92582d96aac77b8c4f9d48ef5b0' => ['3.3.2', '3.3.8'],
            '8c3deb62cb796767ad76f3055e362988' => ['3.3.9', '3.3.9'],
            '44c96d5f02e66f213649daad94300e2e' => ['3.3.10', '3.3.13'],
            'dcc4e7da4d36ec776dd2f321093de714' => ['3.3.14', '3.3.26'],
            'dd160a915c4d52d01b83f520e376502b' => ['3.3.27', '3.3.28'],
            'f4ba02d5a650c1a2d81b994bd1436729' => ['3.3.29', '3.5.0'],
            '0e774202f2345cfaf390ea06edc5183e' => ['3.6.0', null],
        ],
        'static/css/iframe_editor.css' => [
            '311d86de82a2adc7d9a1f5da4a3411f7' => ['1.7.0', '1.8.0'],
            '7b351e389b30c362651e4b56d7e7171c' => ['1.7.0', '1.8.0'],
            'f5e06bf8fcd57a06228045f3c07b7858' => ['1.8.3', '1.8.3'],
            'ee5130ca8f138a5e0290b1025b1dd4ab' => ['1.8.4', '1.8.4'],
            '3ec8d698cedd2503c9c2b26256282a01' => ['1.8.5', '1.8.5'],
            'ce9a5f4c8e470a4d5a45417e018c1b1b' => ['1.8.6', '1.8.7'],
            '6950802f6ea28bb964c4581e9ff54c3c' => ['1.8.8', '1.8.12'],
            '61118ff9a0beeea3203f60aa8888166f' => ['1.8.14', '2.1.0'],
            'a24f0ca1e53c175e1bf091f74df37e2b' => ['2.2.2', '2.5.0'],
            'eb6c3b471926190b8059f49202465b5c' => ['2.5.2', '2.6.1'],
            '09d9db766fe56a55dcfe891a7cc5248a' => ['2.7.0', '3.2.0'],
            'dd85916a07e7759150d389a9c6416ff7' => ['3.3.0', null],
        ],
    ];

    /**
     * @return list<string>
     */
    public static function getFileNames(): array
    {
        return array_keys(self::FILE_HASH_VERSIONS);
    }

    public function getEtherpadVersionRange(string $fileName, ?string $hash): ?VersionRange
    {
        if ($hash === null) {
            return null;
        }

        $versionRange = self::FILE_HASH_VERSIONS[$fileName][$hash] ?? null;
        if ($versionRange !== null) {
            return new VersionRange(
                $versionRange[0],
                $versionRange[1],
            );
        }

        return null;
    }
}
