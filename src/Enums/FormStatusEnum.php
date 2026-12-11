<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Form status
 *
 * Used by:
 * - 082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93.FormStatus
 */
enum FormStatusEnum: string
{
    case ACTIVE = 'ACTIVE';
    case DISABLED = 'DISABLED';
    case DRAFT = 'DRAFT';
}
