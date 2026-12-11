<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Type;

/**
 * Template structure type.
 *
 * Used by:
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.DefaultTemplateStructureApiData.Type
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.V1TemplateStructureApiData.Type
 */
enum StructureApiDataEnum: string
{
    case MEDIA = 'MEDIA';
    case TEXT = 'TEXT';
    case UNSUPPORTED = 'UNSUPPORTED';
}
