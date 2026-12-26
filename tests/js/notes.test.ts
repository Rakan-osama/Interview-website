import { describe, expect, it } from 'vitest';
import { visualSVG } from '../../resources/js/notes/diagrams';
import { calloutHeader, safeColor } from '../../resources/js/notes/ui';
import { markdown } from '../../resources/js/notes/portability';
describe('notes', () => {
    it('escapes graph labels and preserves colors', () => {
        const svg = visualSVG({
            nodes: [
                {
                    id: 'first',
                    shape: 'Start',
                    x: 0,
                    y: 0,
                    width: 260,
                    height: 56,
                    label: '<script>unsafe</script>',
                    color: '#cceeff',
                },
            ],
            edges: [],
        });
        expect(svg).not.toContain('<script>');
        expect(svg).toContain('#cceeff');
        expect(safeColor('url(data:)')).toBe('#5942ea');
    });
    it('protects fenced source when exporting markdown', () => {
        expect(
            markdown({
                type: 'codePanel',
                attrs: { data: { language: 'php', source: '~~~\n    echo 42;' } },
            }),
        ).toBe('~~~~php\n~~~\n    echo 42;\n~~~~');
    });
    it('writes a Markdown table instead of the document representation', () => {
        const row = {
            type: 'tableRow',
            content: [{ type: 'tableCell', content: [{ type: 'text', text: 'red|green' }] }],
        };
        expect(markdown({ type: 'table', content: [row, row] })).toContain('| --- |');
    });
});
