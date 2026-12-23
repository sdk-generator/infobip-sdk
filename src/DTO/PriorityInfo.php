<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PriorityInfo extends DTO
{
    public string $priorityId;

    public string $submittedDate;
}
