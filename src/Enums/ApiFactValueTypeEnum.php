<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Supported value types for a fact definition.
 *
 * Used by:
 * - 284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972c.ApiFactValueType
 */
enum ApiFactValueTypeEnum: string
{
    case BOOLEAN = 'BOOLEAN';
    case NUMBER = 'NUMBER';
    case STRING_ = 'STRING';
}
