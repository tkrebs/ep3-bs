<?php

namespace Base\View\Helper;

use IntlDateFormatter;
use Zend\I18n\View\Helper\DateFormat as ZendDateFormat;

/**
 * Medium dates are also used to prefill date inputs, whose values are parsed by PHP again.
 * PHP cannot parse Spanish month names (like 29 dic 2026), so use a numeric format there.
 */
class DateFormat extends ZendDateFormat
{

    public function __invoke(
        $date,
        $dateType = IntlDateFormatter::NONE,
        $timeType = IntlDateFormatter::NONE,
        $locale = null,
        $pattern = null
    ) {
        if ($pattern === null && $dateType === IntlDateFormatter::MEDIUM
            && strpos($locale ?? $this->getLocale(), 'es') === 0) {

            if ($timeType === IntlDateFormatter::NONE) {
                $pattern = 'dd.MM.yyyy';
            } elseif ($timeType === IntlDateFormatter::SHORT) {
                $pattern = 'dd.MM.yyyy HH:mm';
            }
        }

        return parent::__invoke($date, $dateType, $timeType, $locale, $pattern);
    }

}
