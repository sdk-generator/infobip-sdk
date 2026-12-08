<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Webrtc\Resource1\WebrtcPushConfig;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'page',
        'size',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'page' => 'page',
            'size' => 'size',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
            'format' => 'int32',
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 100,
            'format' => 'int32',
        ],
    ];

    public int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }

    public function __construct(int $page, int $size)
    {
        $this->page = $page;
        $this->size = $size;
        $this->validateLevel('request');
    }
}
