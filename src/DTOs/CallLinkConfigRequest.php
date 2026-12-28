<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\CallLink\Resource1\Configs\Get\Webhook;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CallLinkConfigRequest extends DTO
{
    public CallOptions $callOptions;

    public InitialOptions $initialOptions;

    public bool $isDefault;

    #[Required, Length(min: 1)]
    public string $name;

    public string $subdomainId;

    public Theme $theme;

    public Webhook $webhook;
}
