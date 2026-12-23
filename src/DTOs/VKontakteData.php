<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\VKontakteDataTemplateData;
use \InfobipSDK\Enums\TimeUnit2;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class VKontakteData extends DTO
{
    #[RequestOnly]
    public VKontakteDataTemplateData $templateData;

    #[RequestOnly]
    public string $templateName;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit2 $validityPeriodTimeUnit;
}
