<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BatchTagRequestPeople;
use \SDKRuntime\Models\DTO;

final class BatchTagRequest extends DTO
{
    public BatchTagRequestPeople $people;
}
