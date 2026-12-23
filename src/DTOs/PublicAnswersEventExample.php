<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\EventType2;
use \SDKRuntime\Models\DTO;

final class PublicAnswersEventExample extends DTO
{
    public string $accountKey;

    public DialogInformation $lastDialog;

    public PublicOutboundMessage $outboundMessage;

    public SessionInformationExample $sessionInformation;

    public string $timestamp;

    public EventType2 $type;
}
