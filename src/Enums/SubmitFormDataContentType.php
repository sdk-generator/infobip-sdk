<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SubmitFormDataContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
    case MultipartFormData = 'multipart/form-data';
}
