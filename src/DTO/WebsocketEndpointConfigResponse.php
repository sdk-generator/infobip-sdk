<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\RequestMediaStreamConfigType;
use \SDKRuntime\Models\DTO;

final class WebsocketEndpointConfigResponse extends DTO
{
    public string $id;

    public string $name;

    public RequestMediaStreamConfigType $type;

    public string $url;

    public string $sampleRate;
}
