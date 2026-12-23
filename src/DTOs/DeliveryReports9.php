<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports9Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports9 extends DTO
{
    public DeliveryReports9Results $results;
}
