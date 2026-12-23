<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports8Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports8 extends DTO
{
    public DeliveryReports8Results $results;
}
