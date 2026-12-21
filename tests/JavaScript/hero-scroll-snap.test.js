import assert from 'node:assert/strict';
import test from 'node:test';
import {
    resolveHeroActiveIndex,
    resolveHeroScrollSnap,
} from '../../resources/js/hero-scroll-snap.js';

test('resolves a stopped scroll to the nearest slide start', () => {
    assert.deepEqual(resolveHeroScrollSnap(2200, 500, 800, 5), {
        index: 2,
        top: 2100,
    });

    assert.deepEqual(resolveHeroScrollSnap(2550, 500, 800, 5), {
        index: 3,
        top: 2900,
    });
});

test('leaves the hero when the scroll is outside its snapping range', () => {
    assert.equal(resolveHeroScrollSnap(400, 500, 800, 5), null);
    assert.equal(resolveHeroScrollSnap(4100, 500, 800, 5), null);
});

test('does not snap when there is no scrollable slide sequence', () => {
    assert.equal(resolveHeroScrollSnap(100, 0, 800, 1), null);
});

test('keeps an indicator-selected slide active while smooth scrolling crosses others', () => {
    assert.equal(resolveHeroActiveIndex(2600, 500, 800, 5, 3), 3);
    assert.equal(resolveHeroActiveIndex(2600, 500, 800, 5), 2);
    assert.equal(resolveHeroActiveIndex(3300, 500, 800, 5, 2), 2);
});

test('ignores a requestAnimationFrame timestamp while an indicator target is pending', () => {
    assert.equal(resolveHeroActiveIndex(2600, 500, 800, 5, 3, 90000), 3);
});

test('follows the current scroll position after a manual gesture releases the pending target', () => {
    assert.equal(resolveHeroActiveIndex(2600, 500, 800, 5, null), 2);
});
