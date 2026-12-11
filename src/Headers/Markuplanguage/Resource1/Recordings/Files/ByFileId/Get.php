<?php

declare(strict_types=1);

namespace InfobipSDK\Headers\Markuplanguage\Resource1\Recordings\Files\ByFileId;

final class Get extends \SDKGenerator\Runtime\Headers
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $Range;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $Range = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($Range !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->Range = $Range;
        }
        $this->validateLevel('request');
    }
}
