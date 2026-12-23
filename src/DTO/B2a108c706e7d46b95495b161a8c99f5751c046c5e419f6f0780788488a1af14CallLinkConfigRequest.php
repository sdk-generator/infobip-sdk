<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class B2a108c706e7d46b95495b161a8c99f5751c046c5e419f6f0780788488a1af14CallLinkConfigRequest extends DTO
{
    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14CallOptions $callOptions;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14InitialOptions $initialOptions;

    public bool $isDefault;

    #[Required, Length(min: 1)]
    public string $name;

    public string $subdomainId;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Theme $theme;

    public N2188fec7c48e989bb7053521bdef9d76d71def96483c5304f01cd7e0878f8f14Webhook $webhook;
}
