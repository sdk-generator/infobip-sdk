<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class B5f674fb4d8d190ed269baf3b9aaf29827a4d03ec2de31bb6b608809be9a182bVoiceReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public A22294a21e0a6f95f3711ca1f29de62bd2ce6d8bf890b9e41dadab263638faafError $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public A22294a21e0a6f95f3711ca1f29de62bd2ce6d8bf890b9e41dadab263638faafPrice $price;

    public string $sentAt;

    public A22294a21e0a6f95f3711ca1f29de62bd2ce6d8bf890b9e41dadab263638faafStatus $status;

    public string $to;

    public B5f674fb4d8d190ed269baf3b9aaf29827a4d03ec2de31bb6b608809be9a182bVoiceData $voiceCall;
}
