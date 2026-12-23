<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class AdvancedMessageDeliveryReporting extends DTO
{
    public bool $intermediateReport;

    public bool $notify;

    public bool $receiveTriggeredFailoverReports;

    public string $url;
}
