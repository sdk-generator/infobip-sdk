<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233f.StatusCode
 * - 59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187.StatusCode
 * - 9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698ab.StatusCode
 * - b979cda441a7c661201042835d7dc18eaec3fa68a2905164912469051f8b8866.Status
 * - e89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2.StatusCode
 */
enum StatusCodeEnum: string
{
    case ERROR = 'ERROR';
    case SUCCESS = 'SUCCESS';
}
