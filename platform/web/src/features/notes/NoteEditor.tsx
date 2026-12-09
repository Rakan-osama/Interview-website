import type { Editor, JSONContent } from "@tiptap/core";
import { TaskItem, TaskList } from "@tiptap/extension-list";
import { TableKit } from "@tiptap/extension-table";
import { TextAlign } from "@tiptap/extension-text-align";
import { FontSize, TextStyle } from "@tiptap/extension-text-style";
import { EditorContent, useEditor, useEditorState } from "@tiptap/react";
import StarterKit from "@tiptap/starter-kit";
import {
  Bold, Code2, Italic, Link2, List, ListChecks, ListOrdered, Quote, Redo2, SquareCode, Strikethrough, Table2, Underline, Undo2,
  type LucideIcon,
} from "lucide-react";
import { useState, type FormEvent } from "react";

const sizes = ["12px", "14px", "16px", "18px", "20px", "24px", "32px"];
const allowedLink = (value: string) => /^(?:https?:\/\/[^\s]+|mailto:[^\s]+)$/iu.test(value) && !/\p{C}/u.test(value);
const extensions = [
  StarterKit.configure({
    heading: { levels: [1, 2, 3] },
    link: { openOnClick: false, defaultProtocol: "https", isAllowedUri: (url, context) => context.defaultValidate(url) && allowedLink(url) },
  }),
  TextStyle, FontSize, TextAlign.configure({ types: ["heading", "paragraph"] }),
  TaskList, TaskItem.configure({ nested: true }),
  TableKit.configure({ table: { resizable: true } }),
];

function normalizePastedFormatting(html: string) {
  const template = document.createElement("template");
  template.innerHTML = html;
  for (const element of template.content.querySelectorAll<HTMLElement>("[style]")) {
    const size = element.style.fontSize;
    if (size && !sizes.includes(size)) element.style.removeProperty("font-size");
  }
  for (const link of template.content.querySelectorAll("a")) {
    for (const key of ["class", "target", "rel"]) link.removeAttribute(key);
  }
  return template.innerHTML;
}

export function NoteEditor({ initial, onChange }: { initial: JSONContent; onChange: (document: JSONContent) => void }) {
  const editor = useEditor({
    extensions, content: initial, shouldRerenderOnTransaction: false,
    editorProps: {
      attributes: { class: "note-document", role: "textbox", "aria-label": "Note body", "aria-multiline": "true", dir: "auto" },
      transformPastedHTML: normalizePastedFormatting,
    },
    onUpdate: ({ editor }) => onChange(editor.getJSON()),
  });

  return <div className="note-editor">
    {editor && <EditorTools editor={editor} />}
    <EditorContent editor={editor} />
  </div>;
}

function EditorTools({ editor }: { editor: Editor }) {
  const [link, setLink] = useState<string | null>(null);
  const [linkError, setLinkError] = useState("");
  const state = useEditorState({ editor, selector: ({ editor }) => ({
    heading: editor.isActive("heading") ? Number(editor.getAttributes("heading").level) : 0,
    fontSize: (editor.getAttributes("textStyle").fontSize as string | undefined) ?? "",
    align: ["left", "center", "right", "justify"].find((value) => editor.isActive({ textAlign: value })) ?? "",
    bold: editor.isActive("bold"), italic: editor.isActive("italic"), underline: editor.isActive("underline"),
    strike: editor.isActive("strike"), code: editor.isActive("code"), link: editor.isActive("link"),
    bullet: editor.isActive("bulletList"), ordered: editor.isActive("orderedList"), task: editor.isActive("taskList"),
    quote: editor.isActive("blockquote"), codeBlock: editor.isActive("codeBlock"), table: editor.isActive("table"),
    undo: editor.can().undo(), redo: editor.can().redo(),
  }) });
  const command = () => editor.chain().focus();

  function applyLink(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const value = link?.trim() ?? "";
    const href = /^[a-z][a-z\d+.-]*:/i.test(value) ? value : `https://${value}`;
    if (!value || !allowedLink(href)) {
      setLinkError("Enter a web or email link.");
      return;
    }
    const updated = editor.state.selection.empty && !editor.isActive("link")
      ? command().insertContent({ type: "text", text: value, marks: [{ type: "link", attrs: { href } }] }).run()
      : command().extendMarkRange("link").setLink({ href }).run();
    if (updated) setLink(null);
    else setLinkError("Choose text that can contain a link.");
  }

  return <>
    <div className="note-tools" role="group" aria-label="Note formatting">
      <div className="note-tool-group">
        <Tool label="Undo" icon={Undo2} disabled={!state.undo} run={() => command().undo().run()} />
        <Tool label="Redo" icon={Redo2} disabled={!state.redo} run={() => command().redo().run()} />
      </div>
      <div className="note-tool-group">
        <select aria-label="Text style" value={state.heading} onChange={(event) => {
          const level = Number(event.target.value) as 0 | 1 | 2 | 3;
          if (level) command().setHeading({ level }).run();
          else command().setParagraph().run();
        }}>
          <option value={0}>Paragraph</option><option value={1}>Heading 1</option><option value={2}>Heading 2</option><option value={3}>Heading 3</option>
        </select>
        <select aria-label="Font size" value={state.fontSize} onChange={(event) => {
          if (event.target.value) command().setFontSize(event.target.value).run();
          else command().unsetFontSize().run();
        }}><option value="">Size</option>{sizes.map((size) => <option key={size}>{size}</option>)}</select>
        <select aria-label="Text alignment" value={state.align} onChange={(event) => {
          if (event.target.value) command().setTextAlign(event.target.value).run();
          else command().unsetTextAlign().run();
        }}>
          <option value="">Align</option><option value="left">Left</option><option value="center">Center</option><option value="right">Right</option><option value="justify">Justify</option>
        </select>
      </div>
      <div className="note-tool-group">
        <Tool label="Bold" icon={Bold} pressed={state.bold} run={() => command().toggleBold().run()} />
        <Tool label="Italic" icon={Italic} pressed={state.italic} run={() => command().toggleItalic().run()} />
        <Tool label="Underline" icon={Underline} pressed={state.underline} run={() => command().toggleUnderline().run()} />
        <Tool label="Strikethrough" icon={Strikethrough} pressed={state.strike} run={() => command().toggleStrike().run()} />
        <Tool label="Inline code" icon={Code2} pressed={state.code} run={() => command().toggleCode().run()} />
        <Tool label="Link" icon={Link2} pressed={state.link} run={() => { setLink(String(editor.getAttributes("link").href ?? "")); setLinkError(""); }} />
      </div>
      <div className="note-tool-group">
        <Tool label="Bulleted list" icon={List} pressed={state.bullet} run={() => command().toggleBulletList().run()} />
        <Tool label="Numbered list" icon={ListOrdered} pressed={state.ordered} run={() => command().toggleOrderedList().run()} />
        <Tool label="Checklist" icon={ListChecks} pressed={state.task} run={() => command().toggleTaskList().run()} />
        <Tool label="Quote" icon={Quote} pressed={state.quote} run={() => command().toggleBlockquote().run()} />
        <Tool label="Code block" icon={SquareCode} pressed={state.codeBlock} run={() => command().toggleCodeBlock().run()} />
        <Tool label="Insert table" icon={Table2} disabled={state.table} run={() => command().insertTable({ rows: 3, cols: 3, withHeaderRow: true }).run()} />
      </div>
    </div>
    {state.table && <div className="note-table-tools" role="group" aria-label="Table controls">
      <button type="button" onMouseDown={(event) => event.preventDefault()} onClick={() => command().addRowAfter().run()}>Add row</button>
      <button type="button" onMouseDown={(event) => event.preventDefault()} onClick={() => command().addColumnAfter().run()}>Add column</button>
      <button type="button" onMouseDown={(event) => event.preventDefault()} onClick={() => command().deleteRow().run()}>Remove row</button>
      <button type="button" onMouseDown={(event) => event.preventDefault()} onClick={() => command().deleteColumn().run()}>Remove column</button>
      <button type="button" onMouseDown={(event) => event.preventDefault()} onClick={() => command().deleteTable().run()}>Remove table</button>
    </div>}
    {link !== null && <form className="note-link-form" onSubmit={applyLink}>
      <label>Link address <input autoFocus maxLength={2048} value={link} onChange={(event) => setLink(event.target.value)} placeholder="https://" /></label>
      <button type="submit">Apply</button>
      {state.link && <button type="button" onClick={() => { command().extendMarkRange("link").unsetLink().run(); setLink(null); }}>Remove link</button>}
      {state.link && allowedLink(link) && <a href={link} target="_blank" rel="noreferrer">Open link</a>}
      <button type="button" onClick={() => { setLink(null); editor.commands.focus(); }}>Cancel</button>
      {linkError && <span className="error" role="alert">{linkError}</span>}
    </form>}
  </>;
}

function Tool({ label, icon: Icon, pressed, disabled, run }: {
  label: string; icon: LucideIcon; pressed?: boolean; disabled?: boolean; run: () => void;
}) {
  return <button type="button" title={label} aria-label={label} aria-pressed={pressed} disabled={disabled}
    onMouseDown={(event) => event.preventDefault()} onClick={run}><Icon size={17} aria-hidden="true" /></button>;
}
