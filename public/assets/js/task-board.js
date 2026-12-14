const board = document.querySelector('[data-task-board]');
let draggedTask = null;

function nextTaskAt(column, position) {
    return Array.from(column.querySelectorAll('[data-task-id]')).find(card => {
        const bounds = card.getBoundingClientRect();
        return card !== draggedTask && position < bounds.top + bounds.height / 2;
    });
}

function clearDropIndicators() {
    board.querySelector('.task-drop-target')?.classList.remove('task-drop-target');
    board.querySelector('.task-insert-before')?.classList.remove('task-insert-before');
}

board?.addEventListener('dragstart', event => {
    if (event.target.matches('[data-task-drag]')) {
        draggedTask = event.target.closest('[data-task-id]');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', draggedTask.dataset.taskId);
    }
});

board?.addEventListener('dragover', event => {
    const column = event.target.closest('[data-task-column]');
    if (draggedTask && column) {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'move';
        clearDropIndicators();
        column.classList.add('task-drop-target');
        nextTaskAt(column, event.clientY)?.classList.add('task-insert-before');
    }
});

board?.addEventListener('drop', event => {
    const column = event.target.closest('[data-task-column]');
    if (draggedTask && column) {
        event.preventDefault();
        if (event.target.closest('[data-task-id]') === draggedTask) {
            return;
        }
        const form = draggedTask.querySelector('[data-task-move]');
        form.elements.status.value = column.dataset.taskColumn;
        form.elements.before_task.value = nextTaskAt(column, event.clientY)?.dataset.taskId ?? '';
        form.elements.reorder.value = '1';
        form.requestSubmit();
    }
});

board?.addEventListener('dragend', () => {
    draggedTask = null;
    clearDropIndicators();
});
