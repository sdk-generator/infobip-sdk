<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessagesApiDelivery extends DTO
{
    public bool $intermediateReport;

    public bool $receiveTriggeredFailoverReports;

    public string $url;
}
