<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630Preview extends DTO
{
    #[Format('int32')]
    public int $charactersRemaining;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630LanguageConfiguration $configuration;

    #[Format('int32')]
    public int $messageCount;

    public string $textPreview;
}
