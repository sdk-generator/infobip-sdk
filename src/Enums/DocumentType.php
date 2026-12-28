<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum DocumentType: string
{
    case PREFILLEDDOCUMENT = 'PREFILLED_DOCUMENT';
    case SAMPLE = 'SAMPLE';
    case TEMPLATE = 'TEMPLATE';
}
