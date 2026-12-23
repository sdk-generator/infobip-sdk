<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SenderType;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1Priority extends DTO
{
    #[Required, Format('int32'), Range(min: 1, max: 4)]
    public int $priority;

    #[Required]
    public N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1SenderType $senderType;
}
