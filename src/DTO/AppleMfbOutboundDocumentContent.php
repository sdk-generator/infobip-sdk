<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\{Length, Pattern};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundDocumentContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    #[Length(min: 0, max: 3500)]
    public string $caption;

    #[Length(min: 0, max: 3500)]
    public string $header;

    #[Pattern(''), Length(min: 1)]
    public string $url;
}
