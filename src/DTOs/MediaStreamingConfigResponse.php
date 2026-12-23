<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{AudioEncoding, ResponseMediaStreamConfigType};
use \SDKRuntime\Models\DTO;

final class MediaStreamingConfigResponse extends DTO
{
    public string $id;

    public string $name;

    public ResponseMediaStreamConfigType $type;

    public string $url;

    public AudioEncoding $audioEncoding;
}
