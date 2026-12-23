<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code2, Message2, Status16};
use \SDKRuntime\Models\DTO;

final class KnowYourCustomerMatchResponse404 extends DTO
{
    public Code2 $code;

    public Message2 $message;

    public Status16 $status;
}
