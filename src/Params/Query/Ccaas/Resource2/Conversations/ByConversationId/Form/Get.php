<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource2\Conversations\ByConversationId\Form;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $formId;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $formId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($formId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->formId = $formId;
        }
        $this->validateLevel('request');
    }
}
