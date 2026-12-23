<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsMessageContentType;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsDtmfMessageContent extends DTO
{
    public N781c309206ee4e50226d2695a75a47d5a1a01fb64cb954c3d350b69d70b039a2CallsMessageContentType $type;

    #[Format('int32')]
    public int $dtmfMaxCodeLength;

    public string $dtmfTerminator;

    public string $text;

    #[Format('int32')]
    public int $timeoutSeconds;
}
