<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PersonUniqueFieldType2;
use \SDKRuntime\Models\DTO;

final class BatchDeleteResult2Query extends DTO
{
    public string $identifier;

    public string $sender;

    public PersonUniqueFieldType2 $type;
}
