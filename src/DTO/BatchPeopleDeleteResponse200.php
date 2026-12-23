<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchDeleteResponse2Results;
use \SDKRuntime\Models\DTO;

final class BatchPeopleDeleteResponse200 extends DTO
{
    public BatchDeleteResponse2Results $results;
}
