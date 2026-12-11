<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Zalo\Resource1\Sender\BySender\Media;

final class ByMediaId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'mediaId',
        'sender',
    ];

    public string $mediaId;
    public string $sender;

    public function __construct(string $mediaId, string $sender)
    {
        $this->mediaId = $mediaId;
        $this->sender = $sender;
        $this->validateLevel('request');
    }
}
