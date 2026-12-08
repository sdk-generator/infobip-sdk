<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource2\Conversations\ByConversationId\Form\Assign;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'formId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'formId' => 'formId',
        ],
    ];

    public string $formId;

    public function __construct(string $formId)
    {
        $this->formId = $formId;
        $this->validateLevel('request');
    }
}
