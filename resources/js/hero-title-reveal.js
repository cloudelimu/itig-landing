export function revealTitleCharacters(characters, reducedMotion, schedule = globalThis.setTimeout) {
    characters.forEach((character) => character.classList.remove('is-revealed'));

    if (reducedMotion) {
        characters.forEach((character) => character.classList.add('is-revealed'));
        return [];
    }

    return characters.map((character, index) => schedule(
        () => character.classList.add('is-revealed'),
        index * 32,
    ));
}
