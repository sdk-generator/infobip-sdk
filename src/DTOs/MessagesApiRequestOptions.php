<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MessagesApiRequestOptions\{RequestSchedulingSettings, UrlOptions};
use \SDKRuntime\Models\DTO;

final class MessagesApiRequestOptions extends DTO
{
    public MessageOrderingOptions $messageOrdering;

    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
