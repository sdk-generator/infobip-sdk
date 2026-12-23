<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454MessageResponseMessageResponseDetails extends DTO
{
    public string $destination;

    public stdClass $details;

    public string $messageId;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454MessageStatus $status;
}
