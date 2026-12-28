<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MmsMoMessagePartArray;
use \InfobipSDK\Collections\MMSMoReport\Group;
use \InfobipSDK\DTOs\Mms\Resource1\Inbox\Reports\Get\Price;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class MMSMoReport extends DTO
{
    public string $applicationId;

    public string $callbackData;

    public string $entityId;

    public string $from;

    public Group $group;

    public MmsMoMessagePartArray $message;

    public string $messageId;

    #[Format('int32')]
    public int $mmsCount;

    public Price $price;

    public string $receivedAt;

    public string $subject;

    public string $to;

    public string $userAgent;
}
