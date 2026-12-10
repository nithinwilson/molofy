import { onMounted, onUnmounted, ref } from 'vue';

export const useMobile = () => {
    const isMobile = ref<boolean | null>(null);
    let media: MediaQueryList | null = null;

    const update = () => {
        isMobile.value = media?.matches ?? false;
    };

    onMounted(() => {
        media = window.matchMedia('(max-width: 992px)');
        update();
        media.addEventListener('change', update);
    });

    onUnmounted(() => {
        media?.removeEventListener('change', update);
    });

    return {
        isMobile,
    };
};