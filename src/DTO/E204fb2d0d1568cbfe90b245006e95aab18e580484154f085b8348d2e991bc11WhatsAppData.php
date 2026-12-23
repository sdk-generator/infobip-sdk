<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11WhatsAppDataContacts, Strings
};
use \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit;
use \SDKRuntime\Attributes\{Format, Pattern, Range, RequestOnly};
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11WhatsAppData extends DTO
{
    #[RequestOnly]
    public string $address;

    #[RequestOnly]
    public string $audioUrl;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11WhatsAppDataContacts $contacts;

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
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11MediaTemplateData $mediaTemplateData;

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
    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11TimeUnit $validityPeriodTimeUnit;

    #[RequestOnly]
    public string $videoUrl;
}
