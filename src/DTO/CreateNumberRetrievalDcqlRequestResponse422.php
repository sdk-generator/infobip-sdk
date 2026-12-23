<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code3, Message3, Status12};
use \SDKRuntime\Models\DTO;

final class CreateNumberRetrievalDcqlRequestResponse422 extends DTO
{
    public Code3 $code;

    public Message3 $message;

    public Status12 $status;
}
