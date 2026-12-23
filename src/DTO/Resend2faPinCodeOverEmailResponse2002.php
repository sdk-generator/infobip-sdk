<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Resend2faPinCodeOverEmailResponse2002 extends DTO
{
    public EmailStatus2 $emailStatus;

    public string $pinId;

    public string $to;
}
