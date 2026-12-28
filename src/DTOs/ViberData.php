<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\TimeUnit;
use \SDKRuntime\Attributes\{Format, Length, Pattern, RequestOnly};
use \SDKRuntime\Models\DTO;

final class ViberData extends DTO
{
    #[RequestOnly, Length(min: 0, max: 30)]
    public string $buttonText;

    #[RequestOnly, Length(min: 0, max: 1000)]
    public string $buttonURL;

    #[RequestOnly, Length(min: 0, max: 25)]
    public string $fileName;

    #[RequestOnly]
    public string $fileType;

    #[RequestOnly, Pattern('^(https?)://.*$')]
    public string $fileUrl;

    #[RequestOnly]
    public bool $forcePrimaryDevice;

    #[RequestOnly, Length(min: 0, max: 1000)]
    public string $imageURL;

    #[RequestOnly]
    public bool $isPromotional;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Length(min: 0, max: 100)]
    public string $trackingData;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit $validityPeriodTimeUnit;
}
