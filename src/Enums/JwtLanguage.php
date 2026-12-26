<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

/**
 * Connect page languages Upload-Post documents; GenerateJwtData also accepts other codes as strings.
 */
enum JwtLanguage: string
{
    case English = 'en';
    case Spanish = 'es';
    case Portuguese = 'pt';
    case French = 'fr';
    case German = 'de';
    case Italian = 'it';
    case Japanese = 'ja';
    case Korean = 'ko';
    case Hindi = 'hi';
    case Vietnamese = 'vi';
    case Indonesian = 'id';
    case Turkish = 'tr';
    case Dutch = 'nl';
    case Polish = 'pl';
    case Arabic = 'ar';
    case Thai = 'th';
}
