<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookMtQuickReplyContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0TextFacebookMtQuickReply extends DTO
{
    public N747c7e4c0b03b254cdcbef02225bbd858a3bba6d956caa5ac2689fea92b213b0FacebookMtQuickReplyContentType $type;

    public string $imageUrl;

    #[Length(min: 0, max: 1000)]
    public string $payload;

    #[Length(min: 0, max: 20)]
    public string $title;
}
