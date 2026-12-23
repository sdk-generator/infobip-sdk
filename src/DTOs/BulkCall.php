<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ActionStatus;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class BulkCall extends DTO
{
    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    public CallEndpoint2 $endpoint;

    public string $externalId;

    public string $from;

    public Platform2 $platform;

    public string $reason;

    public ActionStatus $status;
}
