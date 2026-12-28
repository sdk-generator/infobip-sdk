<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{RequestMediaStreamConfigType, WebsocketEndpointConfigRequestSampleRate};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class WebsocketEndpointConfigRequest extends DTO
{
    #[Required, Length(min: 0, max: 128)]
    public string $name;

    #[Required]
    public RequestMediaStreamConfigType $type;

    #[Required]
    public string $url;

    public WebsocketEndpointConfigRequestSampleRate $sampleRate;
}
