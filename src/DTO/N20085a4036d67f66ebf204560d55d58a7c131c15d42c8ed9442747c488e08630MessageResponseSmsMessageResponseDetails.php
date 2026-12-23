<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630MessageResponseSmsMessageResponseDetails extends DTO
{
    public string $destination;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630SmsMessageResponseDetails $details;

    public string $messageId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630MessageStatus $status;
}
