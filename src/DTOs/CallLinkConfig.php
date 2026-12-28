<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\CallLink\Resource1\Configs\Get\Webhook;
use \SDKRuntime\Models\DTO;

final class CallLinkConfig extends DTO
{
    public CallOptions $callOptions;

    public string $id;

    public InitialOptions $initialOptions;

    public bool $isDefault;

    public string $name;

    public string $subdomainId;

    public Theme $theme;

    public Webhook $webhook;
}
