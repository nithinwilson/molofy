import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { update } from '@/routes/locale';
import type { LocaleDirection, SupportedLocale, TranslationMap } from '@/types';

type ReplacementValues = Record<string, string | number>;

function applyDocumentLocale(code: string, dir: LocaleDirection): void {
    if (typeof document === 'undefined') {
        return;
    }

    document.documentElement.lang = code.replace('_', '-');
    document.documentElement.dir = dir;
}

export function useTranslations() {
    const page = usePage();

    const locale = computed<string>(
        () => (page.props.locale as string | undefined) ?? 'de',
    );

    const locales = computed<SupportedLocale[]>(
        () => (page.props.locales as SupportedLocale[] | undefined) ?? [],
    );

    const translations = computed<TranslationMap>(
        () => (page.props.translations as TranslationMap | undefined) ?? {},
    );

    const direction = computed<LocaleDirection>(() => {
        const active = locales.value.find((item) => item.code === locale.value);

        return active?.dir ?? 'ltr';
    });

    function t(key: string, replacements?: ReplacementValues): string {
        let message = translations.value[key] ?? key;

        if (!replacements) {
            return message;
        }

        for (const [param, value] of Object.entries(replacements)) {
            message = message
                .replaceAll(`:${param}`, String(value))
                .replaceAll(`{${param}}`, String(value));
        }

        return message;
    }

    function setLocale(targetLocale: string): void {
        if (targetLocale === locale.value) {
            return;
        }

        router.post(
            update.url(),
            { locale: targetLocale },
            {
                only: ['locale', 'locales', 'translations'],
                preserveState: true,
                preserveScroll: true,
                onSuccess: () => {
                    const matched = locales.value.find(
                        (item) => item.code === targetLocale,
                    );
                    applyDocumentLocale(targetLocale, matched?.dir ?? 'ltr');
                },
            },
        );
    }

    return {
        locale,
        locales,
        direction,
        translations,
        t,
        setLocale,
    };
}
