<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Send2faPinCodeOverVoiceResponse2002 extends DTO
{
    public string $callStatus;

    public string $externalMessageId;

    public string $ncStatus;

    public string $pinId;

    public string $smsStatus;

    public string $to;
}
