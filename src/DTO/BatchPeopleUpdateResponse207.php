<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchUpdateResponseResults;
use \SDKRuntime\Models\DTO;

final class BatchPeopleUpdateResponse207 extends DTO
{
    public BatchUpdateResponseResults $results;
}
