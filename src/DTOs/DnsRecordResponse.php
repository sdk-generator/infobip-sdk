<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class DnsRecordResponse extends DTO
{
    public string $expectedValue;

    public string $name;

    public string $recordType;

    public bool $verified;
}
