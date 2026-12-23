<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RcsBulkSendRequestMessages;
use \SDKRuntime\Models\DTO;

final class RcsBulkSendRequest extends DTO
{
    public RcsBulkSendRequestMessages $messages;
}
