<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TxtRecordArray;
use \SDKRuntime\Models\DTO;

final class TxtRecordResponse extends DTO
{
    public string $trunkId;

    public TxtRecordArray $txtRecords;
}
