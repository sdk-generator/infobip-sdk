<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsTemplateContentType: string
{
    case CARD = 'CARD';
    case CAROUSEL = 'CAROUSEL';
    case TEXT = 'TEXT';
    case TEXTWITHPDF = 'TEXT_WITH_PDF';
}
