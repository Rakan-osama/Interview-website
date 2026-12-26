import { render } from './render';
import { studyControls } from './study';
import { el, field, button } from './ui';
const root = document.querySelector('[data-cards]');
if (root) {
    const all = JSON.parse(root.dataset.cards),
        filters = root.firstElementChild,
        stage = filters.nextElementSibling;
    let cards = all,
        index = 0,
        difficulty = '',
        topic = '',
        status = '';
    function filter() {
        cards = all.filter(
            (c) =>
                (!difficulty ||
                    ((c.block.attrs.data.difficulty || 'Junior') === difficulty &&
                        c.block.type === 'question')) &&
                (!topic || c.block.attrs.data.topic === topic) &&
                (!status || (c.state?.status || 'new') === status),
        );
        index = 0;
        show();
    }
    filters.append(
        field(
            'Difficulty',
            '',
            (v) => {
                difficulty = v;
                filter();
            },
            [['All levels', ''], 'Junior', 'Mid-level', 'Senior'],
        ),
        field(
            'Topic',
            '',
            (v) => {
                topic = v;
                filter();
            },
            [['All topics', ''], ...new Set(all.map((c) => c.block.attrs.data.topic).filter(Boolean))],
        ),
        field(
            'Status',
            '',
            (v) => {
                status = v;
                filter();
            },
            [
                ['All statuses', ''],
                ['New', 'new'],
                ['Understood', 'understood'],
                ['Needs revision', 'revision'],
            ],
        ),
    );
    function show() {
        if (!cards.length) {
            stage.textContent =
                'No matching study blocks. Add a definition, question, hidden answer or flashcard to a note.';
            return;
        }
        const c = cards[index],
            block = c.block,
            content = el(),
            link = el('a', '', c.title);
        link.href = '/notes/' + c.id + '#block-' + block.attrs.id;
        stage.replaceChildren(
            el('small', 'd-block', 'Card ' + (index + 1) + ' of ' + cards.length),
            link,
            content,
        );
        render(content, { content: [block] }, c.id);
        if (block.type === 'callout') {
            const answer = content.querySelector('.nw-callout>div');
            answer.hidden = true;
            content.append(button('Reveal definition', 'eye', () => (answer.hidden = !answer.hidden), true));
        }
        const move = (delta) => {
            index = (index + delta + cards.length) % cards.length;
            show();
        };
        studyControls(stage, c.id, block.attrs.id, c.state, (state) => {
            c.state = state;
            move(1);
        });
        stage.append(
            button('Previous', 'arrow-left', () => move(-1), true),
            button('Next', 'arrow-right', () => move(1), true),
        );
    }
    show();
}
