<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports16Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports16 extends DTO
{
    public DeliveryReports16Results $results;
}
