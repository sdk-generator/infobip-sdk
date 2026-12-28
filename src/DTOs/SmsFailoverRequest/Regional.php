<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SmsFailoverRequest;

use \InfobipSDK\DTOs\IndiaDlt;
use \SDKRuntime\Models\DTO;

final class Regional extends DTO
{
    public IndiaDlt $indiaDlt;
}
