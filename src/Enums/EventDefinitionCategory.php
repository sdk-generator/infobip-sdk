<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum EventDefinitionCategory: string
{
    case Channel = 'channel';
    case External = 'external';
    case Person = 'person';
    case Product = 'product';
    case Template = 'template';
}
