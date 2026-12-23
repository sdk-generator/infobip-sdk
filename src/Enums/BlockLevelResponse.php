<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BlockLevelResponse: string
{
    case CUSTOMNOTEDITABLE = 'CUSTOM_NOT_EDITABLE';
    case FROMANYSENDER = 'FROM_ANY_SENDER';
    case FROMSENDER = 'FROM_SENDER';
}
