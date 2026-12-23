<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BatchTagEntry extends DTO
{
    public BatchTagEntryQuery $query;
}
