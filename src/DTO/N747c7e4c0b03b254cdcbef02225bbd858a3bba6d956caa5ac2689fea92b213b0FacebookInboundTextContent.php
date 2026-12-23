<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookInboundContentType;
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookInboundTextContent extends DTO
{
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookInboundContentType $type;

    public string $mid;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookMoQuickReply $quickReply;

    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0ReplyTo $replyTo;

    public string $text;
}
