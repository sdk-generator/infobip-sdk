<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Zalo\Resource1\Sender\BySender\Templates;

final class ByTemplateName extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'sender',
        'templateName',
    ];

    public string $sender;
    public int $templateName;

    public function __construct(string $sender, int $templateName)
    {
        $this->sender = $sender;
        $this->templateName = $templateName;
        $this->validateLevel('request');
    }
}
