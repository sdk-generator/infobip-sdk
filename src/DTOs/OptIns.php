<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class OptIns extends DTO
{
    public InteractiveVoiceResponseOptIn $interactiveVoiceResponse;

    public KeywordOptIn $keyword;

    public VerbalOptIn $verbal;

    public WebOptIn $web;
}
