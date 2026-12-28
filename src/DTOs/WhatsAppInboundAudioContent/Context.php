<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WhatsAppInboundAudioContent;

use \SDKRuntime\Models\DTO;

final class Context extends DTO
{
    public string $from;

    public string $groupId;

    public string $id;

    public ReferredProduct $referredProduct;
}
