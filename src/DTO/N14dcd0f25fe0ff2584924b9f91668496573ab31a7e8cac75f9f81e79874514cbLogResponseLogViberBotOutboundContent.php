<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbLogResponseLogViberBotOutboundContentResults;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbLogResponseLogViberBotOutboundContent extends DTO
{
    #[ResponseOnly]
    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbCursorPageInfo $cursor;

    public N14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cbLogResponseLogViberBotOutboundContentResults $results;
}
