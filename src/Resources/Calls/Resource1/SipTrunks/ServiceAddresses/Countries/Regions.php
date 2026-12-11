<?php

declare(strict_types=1);

namespace InfobipSDK\Resources\Calls\Resource1\SipTrunks\ServiceAddresses\Countries;

final class Regions extends \InfobipSDK\Client
{
    private const array GET = [
        'method' => 'GET',
        'path' => '/calls/1/sip-trunks/service-addresses/countries/regions',
        'security' => [
            [
                'IBSSOTokenHeader' => [],
            ],
            [
                'APIKeyHeader' => [],
            ],
            [
                'Basic' => [],
            ],
            [
                'OAuth2' => [],
            ],
        ],
        'errorResponses' => [
            400 => [
                'type' => '\\InfobipSDK\\DTOs\\E8b4ac5a98b4fdd5509637ee70be50d1c508e5a4c9ac2c19485e7cdc7eb9bd4e\\ApiException',
                'schemaNullable' => false,
            ],
            401 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
            403 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
            429 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
            500 => [
                'type' => '\\InfobipSDK\\DTOs\\Api\\Exception',
                'schemaNullable' => false,
            ],
        ],
        'responseType' => '\\InfobipSDK\\Collections\\N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2\\PublicRegionArray',
    ];

    /**
     * Get regions
     *
     * Get regions with shortcodes you'd need for a SIP trunk address.
     */
    public function get(?\InfobipSDK\Params\Query\Calls\Resource1\SipTrunks\ServiceAddresses\Countries\Regions\Get $query = null): \InfobipSDK\Collections\N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2\PublicRegionArray
    {
        if ($query === null) {
            throw new \InvalidArgumentException('Required query parameters are absent.');
        }
        /** @var \InfobipSDK\Collections\N5cec81334b90b810e64e8923d2a0d906614be46012f19935bf49fd13e921d8b2\PublicRegionArray $result */
        $result = $this->executeInputs(self::operation(self::GET), query: $query);
        return $result;
    }
}
