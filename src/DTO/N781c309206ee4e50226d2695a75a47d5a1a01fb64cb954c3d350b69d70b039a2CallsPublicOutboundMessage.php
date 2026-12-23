<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsPublicOutboundMessage extends DTO
{
    public stdClass $channel;

    #[Discriminator('type', ['DTMF_CODE_REQUEST' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsDtmfMessageContent::class, 'FILE' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsFileMessageContent::class, 'HANG_UP' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsHangUpMessageContent::class, 'TEXT' => N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsTextMessageContent::class])]
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsDtmfMessageContent|N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsFileMessageContent|N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsHangUpMessageContent|N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsTextMessageContent $content;
}
