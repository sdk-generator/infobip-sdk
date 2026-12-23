<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742Platform $platform;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742MessageStatus $status;

    public string $to;
}
