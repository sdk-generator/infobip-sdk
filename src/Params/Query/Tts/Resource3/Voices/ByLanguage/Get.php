<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Tts\Resource3\Voices\ByLanguage;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'includeNeural' => 'includeNeural',
        ],
    ];

    public ?bool $includeNeural;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $includeNeural = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($includeNeural !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->includeNeural = $includeNeural;
        }
        $this->validateLevel('request');
    }
}
