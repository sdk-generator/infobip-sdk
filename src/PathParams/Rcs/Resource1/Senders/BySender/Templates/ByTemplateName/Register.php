<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Rcs\Resource1\Senders\BySender\Templates\ByTemplateName;

final class Register extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'sender',
        'templateName',
    ];

    protected const array VALIDATION = [
        'templateName' => [
            'minLength' => 1,
            'maxLength' => 20,
        ],
    ];

    public string $sender;
    public string $templateName {
        set {
            $this->assigning('templateName', $value);
            $this->templateName = $value;
        }
    }

    public function __construct(string $sender, string $templateName)
    {
        $this->sender = $sender;
        $this->templateName = $templateName;
        $this->validateLevel('request');
    }
}
