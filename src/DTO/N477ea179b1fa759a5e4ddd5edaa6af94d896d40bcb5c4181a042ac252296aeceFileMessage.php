<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N450b8e1c5aa2576ea4225d97920eb07c6a588176f5f842cc401b6c579419dc38Type;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N477ea179b1fa759a5e4ddd5edaa6af94d896d40bcb5c4181a042ac252296aeceFileMessage extends DTO
{
    public N450b8e1c5aa2576ea4225d97920eb07c6a588176f5f842cc401b6c579419dc38Type $type;

    #[RequestOnly]
    public string $fileName;

    #[RequestOnly]
    public string $pairedMessageId;

    #[RequestOnly]
    public string $trackingData;

    #[RequestOnly]
    public string $url;
}
