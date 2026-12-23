<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PersonType;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aEventPayloadPersonCreatedRawPayload extends DTO
{
    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aInvokerInfo $invoker;

    public N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aPersonBasicInfo $person;

    public PersonType $personType;

    public string $source;

    public string $sourceId;
}
