<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PersonTagAddedPayload extends DTO
{
    public string $addedTag;

    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public string $source;

    public string $sourceId;
}
