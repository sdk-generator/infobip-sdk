<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessagesApiRequestOptions extends DTO
{
    public MessageOrderingOptions $messageOrdering;

    public RequestSchedulingSettings10 $schedule;

    public UrlOptions2 $tracking;
}
