<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MmsUnificationRequest;

use \InfobipSDK\DTOs\UrlOptions;
use \SDKRuntime\Models\DTO;

final class DefaultMessageRequestOptions extends DTO
{
    public RequestSchedulingSettings $schedule;

    public UrlOptions $tracking;
}
