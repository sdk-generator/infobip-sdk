<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\Omni\Resource1\Advanced\Post\ContactArray;
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\TimeUnit;
use \SDKRuntime\Attributes\{Format, Pattern, Range, RequestOnly};
use \SDKRuntime\Models\DTO;

final class WhatsAppData extends DTO
{
    #[RequestOnly]
    public string $address;

    #[RequestOnly]
    public string $audioUrl;

    public ContactArray $contacts;

    #[RequestOnly]
    public string $fileUrl;

    #[RequestOnly]
    public string $imageUrl;

    #[RequestOnly]
    public string $language;

    #[RequestOnly, Range(min: -90, max: 90)]
    public float $latitude;

    #[RequestOnly]
    public string $locationName;

    #[RequestOnly, Range(min: -180, max: 180)]
    public float $longitude;

    #[RequestOnly]
    public MediaTemplateData $mediaTemplateData;

    #[RequestOnly]
    public bool $previewUrl;

    #[RequestOnly]
    public Strings $templateData;

    #[RequestOnly, Pattern('^[a-z0-9_]{1,512}$')]
    public string $templateName;

    #[RequestOnly]
    public string $templateNamespace;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit $validityPeriodTimeUnit;

    #[RequestOnly]
    public string $videoUrl;
}
