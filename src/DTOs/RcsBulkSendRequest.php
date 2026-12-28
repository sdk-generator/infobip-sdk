<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSendRequestArray;
use \SDKRuntime\Models\DTO;

final class RcsBulkSendRequest extends DTO
{
    public RcsSendRequestArray $messages;
}
