<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Code, Message, Status10};
use \SDKRuntime\Models\DTO;

final class CreateNumberRetrievalDcqlRequestResponse400 extends DTO
{
    public Code $code;

    public Message $message;

    public Status10 $status;
}
