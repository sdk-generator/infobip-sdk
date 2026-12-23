<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReportsResults;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportsResults $results;
}
