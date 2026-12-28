<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\ImageComponent;

enum ComponentType: string
{
    case BOX = 'BOX';
    case BUTTON = 'BUTTON';
    case FILLER = 'FILLER';
    case ICON = 'ICON';
    case IMAGE = 'IMAGE';
    case SEPARATOR = 'SEPARATOR';
    case SPACER = 'SPACER';
    case TEXT = 'TEXT';
}
