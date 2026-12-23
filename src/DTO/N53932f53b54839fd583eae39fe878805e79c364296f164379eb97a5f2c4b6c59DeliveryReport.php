<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public string $doneAt;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageError $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59Platform $platform;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessagePrice $price;

    public string $sender;

    public string $sentAt;

    public N53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59MessageStatus $status;

    public string $to;
}
