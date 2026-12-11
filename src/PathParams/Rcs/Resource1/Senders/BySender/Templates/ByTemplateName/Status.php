<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName;

final class Status extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'sender',
        'templateName',
    ];

    public string $sender;
    public string $templateName;

    public function __construct(string $sender, string $templateName)
    {
        $this->sender = $sender;
        $this->templateName = $templateName;
        $this->validateLevel('request');
    }
}
