<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Whatsapp\Resource1\Senders\BySender\Media;

final class ByMediaId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'mediaId',
        'sender',
    ];

    protected const array VALIDATION = [
        'mediaId' => [
            'minLength' => 1,
        ],
    ];

    public string $mediaId {
        set {
            $this->assigning('mediaId', $value);
            $this->mediaId = $value;
        }
    }
    public string $sender;

    public function __construct(string $mediaId, string $sender)
    {
        $this->mediaId = $mediaId;
        $this->sender = $sender;
        $this->validateLevel('request');
    }
}
