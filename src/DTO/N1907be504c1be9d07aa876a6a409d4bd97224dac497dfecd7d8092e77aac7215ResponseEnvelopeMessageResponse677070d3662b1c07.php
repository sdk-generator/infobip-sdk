<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ResponseEnvelopeMessageResponse3c22bd28835110fe;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ResponseEnvelopeMessageResponse677070d3662b1c07 extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215ResponseEnvelopeMessageResponse3c22bd28835110fe $messages;
}
