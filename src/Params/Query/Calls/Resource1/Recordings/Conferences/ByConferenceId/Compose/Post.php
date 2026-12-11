<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Calls\Resource1\Recordings\Conferences\ByConferenceId\Compose;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\InfobipSDK\Enums\RecordingLocation\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Enum $location;

    public function __construct(\InfobipSDK\Enums\RecordingLocation\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Enum|null|\SDKGenerator\Runtime\Omitted $location = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($location !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->location = $location;
        }
        $this->validateLevel('request');
    }
}
