<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicIamOrigin: string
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
