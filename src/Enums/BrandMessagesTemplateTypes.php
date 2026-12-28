<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum BrandMessagesTemplateTypes: string
{
    case IMAGE = 'IMAGE';
    case IMAGEWIDE = 'IMAGE_WIDE';
    case ITEMLIST = 'ITEM_LIST';
    case TEXT = 'TEXT';
}
