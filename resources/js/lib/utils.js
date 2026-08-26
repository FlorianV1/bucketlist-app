import { usePage } from '@inertiajs/vue3';

export function categoryMeta(value) {
    const fallback = { value, label: value, emoji: '✨', gradient: { from: '#e8a87c', to: '#c97b63' } };

    return usePage().props.categories?.find((category) => category.value === value) ?? fallback;
}

export function gradientStyle(value) {
    const { gradient } = categoryMeta(value);

    return `background-image: linear-gradient(135deg, ${gradient.from} 0%, ${gradient.to} 100%)`;
}

export function initials(name) {
    return (name ?? '')
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((word) => word[0].toUpperCase())
        .join('');
}

export function formatEuro(amount) {
    return new Intl.NumberFormat('nl-NL', {
        style: 'currency',
        currency: 'EUR',
        maximumFractionDigits: 0,
    }).format(amount ?? 0);
}

export function formatDate(value) {
    if (!value) return '';

    return new Date(value).toLocaleDateString('en-GB', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

export function timeAgo(value) {
    if (!value) return '';

    const seconds = Math.floor((Date.now() - new Date(value).getTime()) / 1000);
    const steps = [
        [31536000, 'year'],
        [2592000, 'month'],
        [604800, 'week'],
        [86400, 'day'],
        [3600, 'hour'],
        [60, 'minute'],
    ];

    for (const [span, label] of steps) {
        const count = Math.floor(seconds / span);

        if (count >= 1) return `${count} ${label}${count > 1 ? 's' : ''} ago`;
    }

    return 'just now';
}

export function countdownLabel(days) {
    if (days === null || days === undefined) return null;
    if (days === 0) return 'Today!';
    if (days < 0) return `${Math.abs(days)}d overdue`;
    if (days === 1) return 'Tomorrow';
    if (days > 365) return `${Math.round(days / 36.5) / 10}y to go`;

    return `${days} days to go`;
}
