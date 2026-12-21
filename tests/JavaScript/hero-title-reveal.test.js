import assert from 'node:assert/strict';
import test from 'node:test';
import { revealTitleCharacters } from '../../resources/js/hero-title-reveal.js';

function createCharacter() {
    const classes = new Set();

    return {
        classes,
        classList: {
            add: (name) => classes.add(name),
            remove: (name) => classes.delete(name),
        },
    };
}

test('reveals title characters with a staggered opacity-only class', () => {
    const characters = [createCharacter(), createCharacter(), createCharacter()];
    const scheduled = [];

    const timerIds = revealTitleCharacters(characters, false, (callback, delay) => {
        scheduled.push({ callback, delay });
        return scheduled.length;
    });

    assert.deepEqual(scheduled.map(({ delay }) => delay), [0, 32, 64]);
    assert.deepEqual(timerIds, [1, 2, 3]);
    assert.deepEqual(characters.map(({ classes }) => classes.has('is-revealed')), [false, false, false]);

    scheduled[1].callback();

    assert.deepEqual(characters.map(({ classes }) => classes.has('is-revealed')), [false, true, false]);
});

test('reveals every title character immediately when reduced motion is preferred', () => {
    const characters = [createCharacter(), createCharacter()];
    let schedulerCalled = false;

    const timerIds = revealTitleCharacters(characters, true, () => {
        schedulerCalled = true;
    });

    assert.deepEqual(timerIds, []);
    assert.equal(schedulerCalled, false);
    assert.deepEqual(characters.map(({ classes }) => classes.has('is-revealed')), [true, true]);
});
