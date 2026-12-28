<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\CallLinkConfig\Webhook;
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
