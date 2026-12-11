<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Viber\Resource1\Senders\BySender\Templates;

final class ByTemplateId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'sender',
        'templateId',
    ];

    public string $sender;
    public string $templateId;

    public function __construct(string $sender, string $templateId)
    {
        $this->sender = $sender;
        $this->templateId = $templateId;
        $this->validateLevel('request');
    }
}
