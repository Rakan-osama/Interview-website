import { Node, Extension } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import { TableKit } from '@tiptap/extension-table';
import { TaskList, TaskItem } from '@tiptap/extension-list';
import { UniqueID } from '@tiptap/extension-unique-id';
import { TextStyle, Color, FontSize } from '@tiptap/extension-text-style';
import Highlight from '@tiptap/extension-highlight';
import TextAlign from '@tiptap/extension-text-align';
import { el, atoms, calloutHeader, safeColor } from './ui';
import { widget } from './widgets';
const types = [
    'paragraph',
    'heading',
    'blockquote',
    'bulletList',
    'orderedList',
    'taskList',
    'horizontalRule',
    'table',
    'columns',
    'toggle',
    'callout',
    ...atoms,
];
const data = { default: {}, rendered: false, parseHTML: () => ({}) };
export function extensions(ctx) {
    const attributes = Extension.create({
        name: 'workspaceAttributes',
        addGlobalAttributes() {
            const color = (prop) => ({
                default: null,
                parseHTML: () => null,
                renderHTML: (a) =>
                    a[prop]
                        ? {
                              style:
                                  (prop === 'background' ? 'background-color' : 'color') +
                                  ':' +
                                  safeColor(a[prop]),
                          }
                        : {},
            });
            return [
                {
                    types: ['tableCell', 'tableHeader'],
                    attributes: {
                        background: color('background'),
                        foreground: color('foreground'),
                        vertical: {
                            default: 'top',
                            renderHTML: (a) => ({ style: 'vertical-align:' + a.vertical }),
                        },
                    },
                },
                { types: ['table'], attributes: { data } },
                {
                    types: ['paragraph', 'heading'],
                    attributes: {
                        indent: {
                            default: 0,
                            renderHTML: (a) =>
                                a.indent ? { style: 'margin-inline-start:' + a.indent * 1.5 + 'em' } : {},
                        },
                    },
                },
            ];
        },
    });
    const containers = ['column', 'columns', 'callout', 'toggle'].map((name) =>
        Node.create({
            name,
            group: name === 'column' ? undefined : 'block',
            content: name === 'columns' ? 'column{2,4}' : 'block+',
            isolating: true,
            addAttributes: () => (['toggle', 'callout'].includes(name) ? { data } : {}),
            renderHTML: () => ['div', { class: 'nw-' + name }, 0],
            addNodeView() {
                return ({ node }) => {
                    const dom = el('div', 'nw-' + name),
                        d = node.attrs.data;
                    if (!d) return { dom, contentDOM: dom };
                    const contentDOM = el();
                    if (name === 'callout') dom.append(calloutHeader(dom, d));
                    else {
                        const t = el('button', '', '▾ ' + (d.title || 'Details'));
                        t.type = 'button';
                        t.contentEditable = 'false';
                        t.onclick = () => (contentDOM.hidden = !contentDOM.hidden);
                        dom.append(t);
                    }
                    dom.append(contentDOM);
                    return { dom, contentDOM };
                };
            },
        }),
    );
    return [
        StarterKit.configure({
            codeBlock: false,
            link: {
                openOnClick: false,
                autolink: false,
                linkOnPaste: false,
                HTMLAttributes: { target: '_blank', rel: 'noopener noreferrer' },
            },
        }),
        TextStyle,
        Color,
        FontSize,
        Highlight.configure({ multicolor: true }),
        TextAlign.configure({ types: ['heading', 'paragraph'] }),
        TaskList,
        TaskItem.configure({ nested: true }),
        TableKit.configure({ table: { resizable: true, cellMinWidth: 55 } }),
        attributes,
        ...containers,
        ...atoms.map((name) =>
            Node.create({
                name,
                group: 'block',
                atom: true,
                selectable: true,
                addAttributes: () => ({ data }),
                renderHTML: () => ['div', { 'data-widget': name }],
                addNodeView() {
                    return (props) => widget(props, ctx);
                },
            }),
        ),
        UniqueID.configure({ types, generateID: () => crypto.randomUUID() }),
    ];
}
