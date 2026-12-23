<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PersonAttributeChangedReport extends DTO
{
    #[Required]
    public string $timestamp;

    #[Required]
    public string $type;

    public EventPayloadPersonAttributeChangedRawPayload $payload;
}
