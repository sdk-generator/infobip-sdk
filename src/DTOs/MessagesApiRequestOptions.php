<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\MessagesApi\Resource1\Messages\Post\{RequestSchedulingSettings, UrlOptions};
use \SDKRuntime\Models\DTO;

final class MessagesApiRequestOptions extends DTO
{
    public MessageOrderingOptions $messageOrdering;

    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
