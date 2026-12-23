<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports10Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports10 extends DTO
{
    public DeliveryReports10Results $results;
}
