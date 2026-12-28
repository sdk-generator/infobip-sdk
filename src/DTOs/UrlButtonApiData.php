<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CatalogButtonApiDataType;
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class UrlButtonApiData extends DTO
{
    public CatalogButtonApiDataType $type;

    #[ResponseOnly]
    public string $destinationUrl;

    #[RequestOnly, Pattern('^(ftp|http|https)://(www\\.)?(([-a-z0-9@:%._+~#=]{1,4096}\\.([a-z]{1,63})(\\b|_))|(\\d{1,3}\\.\\d{1,3}\\.\\d{1,3}\\.\\d{1,3}))(:\\d{2,5})?([-a-z0-9()@:%_+,.~!#?&/=\'*;$]+)?')]
    public string $example;

    #[Required, Length(min: 0, max: 25)]
    public string $text;

    #[Required, Length(min: 1)]
    public string $url;
}
