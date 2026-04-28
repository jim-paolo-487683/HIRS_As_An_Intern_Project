import { InertiaLinkProps } from '@inertiajs/vue3';
import { clsx, type ClassValue } from 'clsx';
import { twMerge } from 'tailwind-merge';

export function cn(...inputs: ClassValue[]) {
    return twMerge(clsx(inputs));
}

export function urlIsActive(
    urlToCheck: NonNullable<InertiaLinkProps['href']>,
    currentUrl: string,
    activePaths?: string[]
) {
    const baseUrl = toUrl(urlToCheck);

    // Check if any activePaths match
    if (activePaths && activePaths.length) {
        return activePaths.some(path => currentUrl.startsWith(path));
    }

    // Fallback: exact match or startsWith for nested pages
    return currentUrl === baseUrl || currentUrl.startsWith(baseUrl + '/');
}


export function toUrl(href: NonNullable<InertiaLinkProps['href']>) {
    return typeof href === 'string' ? href : href?.url;
}
