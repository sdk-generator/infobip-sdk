<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CustomEventPayload\CustomData;
use \SDKRuntime\Models\DTO;

final class CustomEventPayload extends DTO
{
    public CustomData $customData;

    public string $definitionId;

    public InvokerInfo $invoker;

    public PersonBasicInfo $person;
}
