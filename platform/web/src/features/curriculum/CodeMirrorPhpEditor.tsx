import { defaultKeymap, history, historyKeymap } from "@codemirror/commands";
import { php } from "@codemirror/lang-php";
import { bracketMatching, defaultHighlightStyle, indentOnInput, syntaxHighlighting } from "@codemirror/language";
import { Compartment, EditorState } from "@codemirror/state";
import { EditorView, highlightActiveLine, keymap, lineNumbers } from "@codemirror/view";
import { useEffect, useRef } from "react";

type Props = { code: string; label: string; onChange?: (code: string) => void };

export default function CodeMirrorPhpEditor({ code, label, onChange }: Props) {
  const host = useRef<HTMLDivElement>(null);
  const editor = useRef<EditorView | null>(null);
  const language = useRef(new Compartment());
  const callback = useRef(onChange);
  const initialCode = useRef(code);
  const readOnly = !onChange;

  useEffect(() => { callback.current = onChange; }, [onChange]);
  useEffect(() => {
    if (!host.current) return;
    const view = new EditorView({
      parent: host.current,
      state: EditorState.create({
        doc: initialCode.current,
        extensions: [
          language.current.of(php({ plain: !initialCode.current.trimStart().startsWith("<?") })),
          lineNumbers(), syntaxHighlighting(defaultHighlightStyle), bracketMatching(),
          EditorState.readOnly.of(readOnly), EditorView.editable.of(!readOnly),
          EditorView.contentAttributes.of({ "aria-label": label, spellcheck: "false", autocapitalize: "off" }),
          ...(readOnly ? [] : [history(), indentOnInput(), highlightActiveLine(), keymap.of([...defaultKeymap, ...historyKeymap])]),
          EditorState.changeFilter.of((transaction) => transaction.newDoc.length <= Math.max(transaction.startState.doc.length, 16000)),
          EditorView.updateListener.of(({ docChanged, state }) => {
            if (docChanged) callback.current?.(state.doc.toString());
          }),
        ],
      }),
    });
    editor.current = view;
    return () => { view.destroy(); editor.current = null; };
  }, [label, readOnly]);

  useEffect(() => {
    const view = editor.current;
    const previous = view?.state.doc.toString();
    if (!view || previous === undefined || previous === code) return;
    view.dispatch({ changes: { from: 0, to: view.state.doc.length, insert: code } });
  }, [code, readOnly]);
  const plain = !code.trimStart().startsWith("<?");
  useEffect(() => {
    editor.current?.dispatch({ effects: language.current.reconfigure(php({ plain })) });
  }, [plain, readOnly]);

  return <div className="php-ide" dir="ltr" ref={host} />;
}
