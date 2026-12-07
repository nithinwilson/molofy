import { router } from '@inertiajs/vue3';
import Toast from 'bootstrap/js/dist/toast';
import type { FlashToast } from '@/types/ui';

let container: HTMLElement | null = null;

function getContainer(): HTMLElement {
    if (container && document.body.contains(container)) {
        return container;
    }

    container = document.createElement('div');
    container.className =
        'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '1090';
    document.body.appendChild(container);

    return container;
}

function showToast(data: FlashToast): void {
    const el = document.createElement('div');
    el.className = `toast align-items-center text-bg-${data.type === 'error' ? 'danger' : data.type} border-0`;
    el.setAttribute('role', 'alert');
    el.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${data.message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;

    getContainer().appendChild(el);
    const toast = new Toast(el, { delay: 5000 });
    toast.show();
    el.addEventListener('hidden.bs.toast', () => el.remove());
}

export function initializeFlashToast(): void {
    router.on('flash', (event) => {
        const flash = (event as CustomEvent).detail?.flash;
        const data = flash?.toast as FlashToast | undefined;

        if (!data) {
            return;
        }

        showToast(data);
    });
}