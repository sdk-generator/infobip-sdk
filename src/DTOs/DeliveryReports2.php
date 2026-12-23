<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports2Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports2 extends DTO
{
    public DeliveryReports2Results $results;
}
