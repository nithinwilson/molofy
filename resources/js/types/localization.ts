export type LocaleDirection = 'ltr' | 'rtl';

export type SupportedLocale = {
    code: string;
    name: string;
    dir: LocaleDirection;
};

export type TranslationMap = Record<string, string>;
