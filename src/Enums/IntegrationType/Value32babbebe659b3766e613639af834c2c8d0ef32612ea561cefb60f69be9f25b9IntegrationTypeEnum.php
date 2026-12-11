<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\IntegrationType;

/**
 * Integration type.
 *
 * Used by:
 * - 32babbebe659b3766e613639af834c2c8d0ef32612ea561cefb60f69be9f25b9.IntegrationType.IntegrationType
 * - 46339420b556d1893a150250c0e3220eb8057cd2fc4110e601753f705fc1f8c4.SimpleReport.IntegrationType
 */
enum Value32babbebe659b3766e613639af834c2c8d0ef32612ea561cefb60f69be9f25b9IntegrationTypeEnum: string
{
    case FACEBOOK = 'FACEBOOK';
    case VIBER = 'VIBER';
    case WHATSAPP = 'WHATSAPP';
}
