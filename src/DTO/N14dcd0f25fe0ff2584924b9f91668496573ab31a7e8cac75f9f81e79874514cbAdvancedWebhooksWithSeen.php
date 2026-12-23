<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbAdvancedWebhooksWithSeen extends DTO
{
    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    public string $contentType;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbAdvancedMessageDeliveryReporting $delivery;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbSeenStatusReporting $seen;
}
