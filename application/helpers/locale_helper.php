<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Currency locale helper
 * Uses PHP intl (NumberFormatter) when available; falls back to number_format when not (e.g. XAMPP without intl).
 */

function _locale_has_intl()
{
    return class_exists('NumberFormatter');
}

function current_language_code()
{
    return get_instance()->config->item('language_code');
}

function current_language()
{
    return get_instance()->config->item('language');
}

function currency_side()
{
    $config = get_instance()->config;

    if (!_locale_has_intl()) {
        return TRUE; // symbol on right is less common; default to left
    }

    $fmt = new \NumberFormatter($config->item('number_locale'), \NumberFormatter::CURRENCY);
    $fmt->setSymbol(\NumberFormatter::CURRENCY_SYMBOL, $config->item('currency_symbol'));

    return !preg_match('/^¤/', $fmt->getPattern());
}

function quantity_decimals()
{
    $config = get_instance()->config;

    return $config->item('quantity_decimals') ? $config->item('quantity_decimals') : 0;
}

function totals_decimals()
{
    $config = get_instance()->config;

    return $config->item('currency_decimals') ? $config->item('currency_decimals') : 0;
}

function cash_decimals()
{
    $config = get_instance()->config;

    return $config->item('cash_decimals') ? $config->item('cash_decimals') : 0;
}

function tax_decimals()
{
    $config = get_instance()->config;

    return $config->item('tax_decimals') ? $config->item('tax_decimals') : 0;
}

function to_currency($number)
{
//    return $number;
    return to_decimals($number, 'currency_decimals', 2); // 2 = CURRENCY
}

/** Fallback when intl extension is not loaded (e.g. XAMPP). */
function _to_decimals_fallback($number, $decimals_key, $is_currency = FALSE)
{
    $config = get_instance()->config;
    $decimals = (int) $config->item($decimals_key);
    $thousands = $config->item('thousands_separator');
    $sep = (empty($thousands) || $thousands === 'false') ? '' : ',';
    $formatted = number_format((float) $number, $decimals, '.', $sep);
    if ($is_currency) {
        $symbol = $config->item('currency_symbol');
        $formatted = $symbol . $formatted;
    }
    return $formatted;
}

function to_currency_no_money($number)
{
    return to_decimals($number, 'currency_decimals');
}

function to_currency_tax($number)
{
    $config = get_instance()->config;

    if ($config->item('customer_sales_tax_support') == '1') {
        return to_decimals($number, 'currency_decimals', 2); // 2 = CURRENCY
    } else {
        return to_decimals($number, 'tax_decimals', 2); // 2 = CURRENCY
    }
}

function to_tax_decimals($number)
{
    // taxes that are NULL, '' or 0 don't need to be displayed
    // NOTE: do not remove this line otherwise the items edit form will show a tax with 0 and it will save it
    if(empty($number))
    {
        return $number;
    }

    return to_decimals($number, 'tax_decimals');
}

function to_quantity_decimals($number)
{
    return to_decimals($number, 'quantity_decimals');
}

function to_decimals($number, $decimals, $type = 1)
{
    // ignore empty strings and return
    // NOTE: do not use empty() here: empty('0') is true and would drop valid zero values in tables
    if (!isset($number)) {
        return $number;
    }
    // 1 = DECIMAL, 2 = CURRENCY (use numeric to avoid loading NumberFormatter when intl missing)
    $is_currency = ($type === 2);

    if (!_locale_has_intl()) {
        return _to_decimals_fallback($number, $decimals, $is_currency);
    }

    // PHP 8.1+ NumberFormatter::format() requires int|float, not string (e.g. '' from new-item forms)
    if (!is_numeric($number)) {
        return $number;
    }

    $config = get_instance()->config;
    $fmt = new \NumberFormatter($config->item('number_locale'), $type);
    $fmt->setAttribute(\NumberFormatter::MIN_FRACTION_DIGITS, $config->item($decimals));
    $fmt->setAttribute(\NumberFormatter::MAX_FRACTION_DIGITS, $config->item($decimals));
    if (empty($config->item('thousands_separator'))) {
        $fmt->setAttribute(\NumberFormatter::GROUPING_SEPARATOR_SYMBOL, '');
    }
    $fmt->setSymbol(\NumberFormatter::CURRENCY_SYMBOL, $config->item('currency_symbol'));

    return $fmt->format((float) $number);
}

function parse_decimals($number)
{
    // ignore empty strings and return
    if (empty($number)) {
        return $number;
    }

    if (!_locale_has_intl()) {
        $config = get_instance()->config;
        $thousands = $config->item('thousands_separator');
        if (!empty($thousands) && $thousands !== 'false') {
            $number = str_replace($thousands, '', $number);
        }
        return (float) $number;
    }

    $config = get_instance()->config;
    $fmt = new \NumberFormatter($config->item('number_locale'), \NumberFormatter::DECIMAL);
    if (empty($config->item('thousands_separator'))) {
        $fmt->setAttribute(\NumberFormatter::GROUPING_SEPARATOR_SYMBOL, '');
    }

    return $fmt->parse($number);
}

function bn2enNumber($number){
    $search_array= array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
    $replace_array= array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
    $bn_number = str_replace($replace_array, $search_array,  $number);

    return $bn_number;
}

function en2bnNumber($number){
    $search_array= array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০");
    $replace_array= array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0");
    $en_number = str_replace($search_array, $replace_array,  $number);

    return $en_number;
}
/*
 * Time locale conversion utility
 */

function dateformat_momentjs($php_format)
{
    $SYMBOLS_MATCHING = array(
        'd' => 'DD',
        'D' => 'ddd',
        'j' => 'D',
        'l' => 'dddd',
        'N' => 'E',
        'S' => 'o',
        'w' => 'e',
        'z' => 'DDD',
        'W' => 'W',
        'F' => 'MMMM',
        'm' => 'MM',
        'M' => 'MMM',
        'n' => 'M',
        't' => '', // no equivalent
        'L' => '', // no equivalent
        'o' => 'YYYY',
        'Y' => 'YYYY',
        'y' => 'YY',
        'a' => 'a',
        'A' => 'A',
        'B' => '', // no equivalent
        'g' => 'h',
        'G' => 'H',
        'h' => 'hh',
        'H' => 'HH',
        'i' => 'mm',
        's' => 'ss',
        'u' => 'SSS',
        'e' => 'zz', // deprecated since version $1.6.0 of moment.js
        'I' => '', // no equivalent
        'O' => '', // no equivalent
        'P' => '', // no equivalent
        'T' => '', // no equivalent
        'Z' => '', // no equivalent
        'c' => '', // no equivalent
        'r' => '', // no equivalent
        'U' => 'X'
    );

    return strtr($php_format, $SYMBOLS_MATCHING);
}

function dateformat_bootstrap($php_format)
{
    $SYMBOLS_MATCHING = array(
        // Day
        'd' => 'dd',
        'D' => 'd',
        'j' => 'd',
        'l' => 'dd',
        'N' => '',
        'S' => '',
        'w' => '',
        'z' => '',
        // Week
        'W' => '',
        // Month
        'F' => 'MM',
        'm' => 'mm',
        'M' => 'M',
        'n' => 'm',
        't' => '',
        // Year
        'L' => '',
        'o' => '',
        'Y' => 'yyyy',
        'y' => 'yy',
        // Time
        'a' => 'p',
        'A' => 'P',
        'B' => '',
        'g' => 'H',
        'G' => 'h',
        'h' => 'HH',
        'H' => 'hh',
        'i' => 'ii',
        's' => 'ss',
        'u' => ''
    );

    return strtr($php_format, $SYMBOLS_MATCHING);
}

?>
