<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BatchDeleteRequest2People;
use \SDKRuntime\Models\DTO;

final class BatchPeopleDeleteBody extends DTO
{
    public BatchDeleteRequest2People $people;
}
