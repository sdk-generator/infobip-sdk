<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ResponseMediaStreamConfigType;
use \SDKRuntime\Models\DTO;

final class WebsocketEndpointConfigResponse extends DTO
{
    public string $id;

    public string $name;

    public ResponseMediaStreamConfigType $type;

    public string $url;

    public string $sampleRate;
}
