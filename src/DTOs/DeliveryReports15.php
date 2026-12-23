<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports15Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports15 extends DTO
{
    public DeliveryReports15Results $results;
}
