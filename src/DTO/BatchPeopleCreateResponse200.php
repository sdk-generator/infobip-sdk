<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchCreateResponse2Results;
use \SDKRuntime\Models\DTO;

final class BatchPeopleCreateResponse200 extends DTO
{
    public BatchCreateResponse2Results $results;
}
