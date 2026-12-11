<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Event definition category.
 *
 * Used by:
 * - fadcd3a5e2560b383cc614bf34d902f536c2b4a12ddd61a5d337e7d4f40ab864.EventDefinitionCategory
 */
enum EventDefinitionCategoryEnum: string
{
    case Channel = 'channel';
    case External = 'external';
    case Person = 'person';
    case Product = 'product';
    case Template = 'template';
}
