<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventPayloadPersonAttributeChangedRawPayload extends DTO
{
    public string $attributeName;

    public string $from;

    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public string $source;

    public string $sourceId;

    public string $to;
}
