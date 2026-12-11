<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Content scope of the node.
 *
 * Used by:
 * - 09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1ed.ContentScope
 * - 14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cb.ViberBotOpenUrlType
 */
enum ContentScopeEnum: string
{
    case EXTERNAL = 'EXTERNAL';
    case INTERNAL = 'INTERNAL';
}
