<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The information which describes the source of the last modification of record.
 *
 * Used by:
 * - 900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0.PublicIamOrigin
 * - bd4ede8ed45be5abed1981f01dd3d5e59730966bed7e4695994e920454030b86.IamOrigin
 */
enum PublicIamOriginEnum: string
{
    case ANSWERS = 'ANSWERS';
    case API = 'API';
    case COMPUTED = 'COMPUTED';
    case CONVERSATIONS = 'CONVERSATIONS';
    case DYNAMICS = 'DYNAMICS';
    case FACEBOOK = 'FACEBOOK';
    case FORMS = 'FORMS';
    case INTEGRATION = 'INTEGRATION';
    case LINE = 'LINE';
    case PORTAL = 'PORTAL';
    case PUSH = 'PUSH';
    case SALESFORCE = 'SALESFORCE';
    case TELEGRAM = 'TELEGRAM';
    case WEBSDK = 'WEB_SDK';
    case ZAPIER = 'ZAPIER';
}
