<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PersonType;
use \SDKRuntime\Models\DTO;

final class EventPayloadPersonCreatedRawPayload extends DTO
{
    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public PersonType $personType;

    public string $source;

    public string $sourceId;
}
