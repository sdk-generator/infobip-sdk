<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class SendDtmf extends DTO
{
    #[Wire('action')]
    public const string ACTION = 'sendDtmf';

    #[Required, Length(min: 1)]
    public string $dtmf;
}
