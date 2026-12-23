<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PersonTagRemovedPayload extends DTO
{
    public InvokerInfo $invoker;

    public PersonBasicInfo $person;

    public string $removedTag;

    public string $source;

    public string $sourceId;
}
