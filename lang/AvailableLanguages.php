<?php

require_once(ROOT_DIR . 'lang/AvailableLanguage.php');

class AvailableLanguages
{
    /**
     * @return array|AvailableLanguage[]
     */
    public static function GetAvailableLanguages()
    {
        return [
            
            'en_us' => new AvailableLanguage('en_us', 'en_us.php', 'English US'),
            'th_th' => new AvailableLanguage('th_th', 'th_th.php', 'Thai'),
        ];
    }

    public static function Contains($language)
    {
        $languages = self::GetAvailableLanguages();

        return array_key_exists(strtolower($language), $languages);
    }
}
