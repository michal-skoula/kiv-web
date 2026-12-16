const list = document.getElementById('route-stops');
const template = document.getElementById('route-stop-template');

/**
 * Numbers the rows 1..n again, after one was added or removed.
 */
function renumber() {
    let number = 1;
    for (const row of list.children) {
        row.querySelector('span').textContent = number + '.';
        row.querySelector('select').setAttribute('aria-label', 'Zastávka ' + number);
        number++;
    }
}

/**
 * Appends a copy of the empty row from the `<template>`.
 */
function addStop() {
    const row = template.content.firstElementChild.cloneNode(true);
    list.append(row);
    renumber();
    row.querySelector('select').focus();
}

// one listener on the list instead of one per ×, so rows added later work too.
list.addEventListener('click', (event) => {
    const button = event.target.closest('[data-remove]');
    if (button) {
        button.closest('li').remove();
        renumber();
    }
});

document.getElementById('add-route-stop').addEventListener('click', addStop);
