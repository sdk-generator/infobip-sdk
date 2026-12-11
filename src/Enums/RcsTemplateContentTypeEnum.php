<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Template content type.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsTemplateContentType
 */
enum RcsTemplateContentTypeEnum: string
{
    case CARD = 'CARD';
    case CAROUSEL = 'CAROUSEL';
    case TEXT = 'TEXT';
    case TEXTWITHPDF = 'TEXT_WITH_PDF';
}
