<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PersonDeletedPayloadPersonType;
use \SDKRuntime\Models\DTO;

final class PersonDeletedPayload extends DTO
{
    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public PersonDeletedPayloadPersonType $personType;

    public string $source;
}
