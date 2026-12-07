<?php

namespace App\Imports;

use DateTime;
use DateTimeInterface;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ExcelImportNormalizer
{
    public static function decimal($value)
    {
        if (!is_string($value)) {
            return $value;
        }

        $value = trim($value);

        return preg_match('/^-?\d+,\d+$/', $value)
            ? str_replace(',', '.', $value)
            : $value;
    }

    public static function dateTime($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d H:i:s');
        }

        if (is_numeric($value) && (float) $value >= 1 && (float) $value <= 2958465) {
            return ExcelDate::excelToDateTimeObject((float) $value)->format('Y-m-d H:i:00');
        }

        if (!is_string($value)) {
            return $value;
        }

        $formats = [
            'Y-m-d H:i:s',
            'Y-m-d H:i',
            'Y-m-d\TH:i:s',
            'Y-m-d\TH:i',
            'd-m-Y H:i:s',
            'd-m-Y H:i',
            'd/m/Y H:i:s',
            'd/m/Y H:i',
            'Y-m-d',
            'd-m-Y',
            'd/m/Y',
        ];

        foreach ($formats as $format) {
            $date = DateTime::createFromFormat('!' . $format, trim($value));
            $errors = DateTime::getLastErrors();

            if (
                $date !== false
                && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))
            ) {
                return $date->format('Y-m-d H:i:s');
            }
        }

        return trim($value);
    }
}
