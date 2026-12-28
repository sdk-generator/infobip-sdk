<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventPayloadPersonCreatedRawPayloadPersonType;
use \SDKRuntime\Models\DTO;

final class PersonDeletedPayload extends DTO
{
    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public EventPayloadPersonCreatedRawPayloadPersonType $personType;

    public string $source;
}
