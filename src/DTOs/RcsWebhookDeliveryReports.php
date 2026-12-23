<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsWebhookDeliveryReportsResults;
use \SDKRuntime\Models\DTO;

final class RcsWebhookDeliveryReports extends DTO
{
    public RcsWebhookDeliveryReportsResults $results;
}
