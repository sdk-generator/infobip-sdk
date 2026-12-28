<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Calls\Resource1\Bulks\Post\{BulkEndpoint, Platform};
use \InfobipSDK\Enums\ActionStatus;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class BulkCall extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    public BulkEndpoint $endpoint;

    public string $externalId;

    public string $from;

    public Platform $platform;

    public string $reason;

    public ActionStatus $status;
}
