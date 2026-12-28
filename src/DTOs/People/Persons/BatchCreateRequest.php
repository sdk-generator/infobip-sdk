<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\People\Persons;

use \InfobipSDK\Collections\BatchCreateRequest\IamPersonV2Array;
use \SDKRuntime\Models\DTO;

final class BatchCreateRequest extends DTO
{
    public IamPersonV2Array $people;
}
