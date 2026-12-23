<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type16;
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaUrlButtonApiData extends DTO
{
    public Type16 $type;

    #[ResponseOnly]
    public string $destinationUrl;

    #[RequestOnly, Pattern('^(ftp|http|https)://(www\\.)?(([-a-z0-9@:%._+~#=]{1,4096}\\.([a-z]{1,63})(\\b|_))|(\\d{1,3}\\.\\d{1,3}\\.\\d{1,3}\\.\\d{1,3}))(:\\d{2,5})?([-a-z0-9()@:%_+,.~!#?&/=\'*;$]+)?')]
    public string $example;

    #[Length(min: 0, max: 25)]
    public string $text;

    #[Length(min: 1)]
    public string $url;
}
