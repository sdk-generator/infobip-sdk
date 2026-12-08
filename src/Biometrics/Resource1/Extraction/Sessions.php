<?php

declare(strict_types=1);

namespace InfobipSDK\Biometrics\Resource1\Extraction;

final class Sessions extends \InfobipSDK\InfobipOpenAPISpecificationSDK
{
    /** DELETE /biometrics/1/extraction/sessions [operationId: delete-biometrics-extraction-session] */
    /**
     * Abort Extraction Session
     *
     * This function is used to abort the session. Use `sessionId` received in the [Create Extraction Session](#platform-connectivity/biometrics/create-biometrics-extraction-session) response.
     */
    public static function delete(?\InfobipSDK\Headers\Biometrics\Resource1\Extraction\Sessions\Delete $headers = null): void
    {
        self::client()->resource(\InfobipSDK\Resources\Biometrics\Resource1\Extraction\Sessions::class)->delete($headers);
    }

    /** GET /biometrics/1/extraction/sessions [operationId: get-biometrics-extraction-session] */
    /**
     * Get Extraction Session
     *
     * This function is used to retrieve a session by `sessionId` received in [Create Extraction Session](#platform-connectivity/biometrics/create-biometrics-extraction-session) response.
     */
    public static function get(?\InfobipSDK\Headers\Biometrics\Resource1\Extraction\Sessions\Get $headers = null): \InfobipSDK\DTOs\N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9\GetSessionResponse
    {
        return self::client()->resource(\InfobipSDK\Resources\Biometrics\Resource1\Extraction\Sessions::class)->get($headers);
    }

    /** POST /biometrics/1/extraction/sessions [operationId: create-biometrics-extraction-session] */
    /**
     * Create Extraction Session
     *
     * This function is used to initiate a session. It is the very first step for extraction application.
     */
    public static function post(\InfobipSDK\DTOs\N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9\ExtractionSessionRequest $body): \InfobipSDK\DTOs\N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9\CreatedSessionResponse
    {
        return self::client()->resource(\InfobipSDK\Resources\Biometrics\Resource1\Extraction\Sessions::class)->post($body);
    }
}
