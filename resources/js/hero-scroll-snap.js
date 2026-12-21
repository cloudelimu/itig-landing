export function resolveHeroActiveIndex(
    scrollY,
    pinTopDoc,
    stepS,
    count,
    pendingIndex = null,
) {
    if (count < 1) {
        return 0;
    }

    if (pendingIndex !== null) {
        return Math.min(count - 1, Math.max(0, pendingIndex));
    }

    const scrolled = scrollY - pinTopDoc;
    const index = Math.floor(scrolled / Math.max(1, stepS));

    return Math.min(count - 1, Math.max(0, index));
}

export function resolveHeroScrollSnap(scrollY, pinTopDoc, stepS, count) {
    if (count < 2 || stepS <= 0) {
        return null;
    }

    const scrolled = scrollY - pinTopDoc;
    const scrollRange = stepS * count;

    if (scrolled < 0 || scrolled >= scrollRange - stepS / 2) {
        return null;
    }

    const index = Math.min(count - 1, Math.max(0, Math.round(scrolled / stepS)));

    return {
        index,
        top: pinTopDoc + index * stepS,
    };
}
