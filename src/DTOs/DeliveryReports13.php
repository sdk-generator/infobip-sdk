<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports13Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports13 extends DTO
{
    public DeliveryReports13Results $results;
}
