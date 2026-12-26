<?php
namespace App\Services\Notes;

use App\Models\Note;
use Illuminate\Support\Str;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\Extension\Strikethrough\StrikethroughExtension;
use League\CommonMark\Extension\TaskList\TaskListExtension;
use League\CommonMark\Parser\MarkdownParser;

final class Convert
{
    public static function existing(Note $note): array
    {
        if ($note->content) {
            return $note->content;
        }
        if ($note->hasImportedDocument()) {
            return self::normalize($note->document);
        }
        if ($note->body_is_markdown) {
            return self::markdown($note->body);
        }
        return self::normalize([
            "type" => "doc",
            "content" => [["type" => "paragraph", "content" => self::text($note->body)]],
        ]);
    }
    private static function normalize(array $n): array
    {
        if ($n["type"] === "codeBlock") {
            $n = [
                "type" => "codePanel",
                "attrs" => [
                    "data" => [
                        "source" => \App\Support\ImportedNoteDocument::text($n),
                        "language" => $n["attrs"]["language"] ?? "text",
                    ],
                ],
            ];
        }
        if (in_array($n["type"], Document::BLOCKS, true)) {
            $n["attrs"]["id"] = (string) Str::uuid();
        }
        if (isset($n["content"])) {
            $n["content"] = array_map(self::normalize(...), $n["content"]);
        }
        return $n;
    }
    public static function markdown(string $source): array
    {
        $env = new Environment(["max_nesting_level" => 20, "max_delimiters_per_line" => 1000]);
        foreach (
            [
                new CommonMarkCoreExtension(),
                new TableExtension(),
                new TaskListExtension(),
                new StrikethroughExtension(),
            ]
            as $ext
        ) {
            $env->addExtension($ext);
        }
        $doc = (new MarkdownParser($env))->parse($source);
        return self::normalize(["type" => "doc", "content" => self::children($doc) ?: [["type" => "paragraph"]]]);
    }
    private static function text(string $text, array $marks = []): array
    {
        return $text === ""
            ? []
            : [array_filter(["type" => "text", "text" => $text, "marks" => $marks], fn($v) => $v !== [])];
    }
    private static function children($n, array $marks = []): array
    {
        $result = [];
        foreach ($n->children() as $child) {
            array_push($result, ...self::convert($child, $marks));
        }
        return $result;
    }
    private static function convert($n, array $marks): array
    {
        $name = class_basename($n);
        $attrs = [];
        $style = [
            "Strong" => "bold",
            "Emphasis" => "italic",
            "Strikethrough" => "strike",
            "Code" => "code",
            "Link" => "link",
        ];
        if (isset($style[$name])) {
            $mark = ["type" => $style[$name]];
            if ($name === "Link") {
                if (!Document::safeUrl($n->getUrl())) {
                    return self::children($n, $marks);
                }
                $mark["attrs"] = ["href" => $n->getUrl()];
            }
            $marks[] = $mark;
            return $name === "Code" ? self::text($n->getLiteral(), $marks) : self::children($n, $marks);
        }
        if (
            $name === "Paragraph" &&
            $n->firstChild() instanceof \League\CommonMark\Extension\CommonMark\Node\Inline\Image &&
            $n->firstChild() === $n->lastChild()
        ) {
            $image = $n->firstChild();
            if (Document::safeUrl($image->getUrl(), true)) {
                return [
                    [
                        "type" => "media",
                        "attrs" => [
                            "data" => [
                                "url" => $image->getUrl(),
                                "alt" => implode("", array_column(self::children($image), "text")),
                                "caption" => $image->getTitle() ?? "",
                            ],
                        ],
                    ],
                ];
            }
        }
        if ($name === "Image") {
            return self::text(($n->getTitle() ?: "Image") . " (" . $n->getUrl() . ")", $marks);
        }
        if ($name === "Newline") {
            return [["type" => "hardBreak"]];
        }
        if ($name === "TaskListItemMarker") {
            return [];
        }
        if ($name === "TableSection") {
            return self::children($n);
        }
        if ($name === "HtmlBlock") {
            return [["type" => "paragraph", "content" => self::text($n->getLiteral())]];
        }
        if (in_array($name, ["FencedCode", "IndentedCode"])) {
            return [
                [
                    "type" => "codePanel",
                    "attrs" => [
                        "data" => [
                            "language" => $name === "FencedCode" ? $n->getInfoWords()[0] ?? "text" : "text",
                            "source" => $n->getLiteral(),
                        ],
                    ],
                ],
            ];
        }
        if (method_exists($n, "getLiteral")) {
            return self::text($n->getLiteral(), $marks);
        }
        $content = self::children($n, $marks);
        $type = match ($name) {
            "Paragraph" => "paragraph",
            "Heading" => "heading",
            "BlockQuote" => "blockquote",
            "ThematicBreak" => "horizontalRule",
            "ListBlock" => $n->getListData()->type === "ordered" ? "orderedList" : "bulletList",
            "ListItem" => "listItem",
            "Table" => "table",
            "TableRow" => "tableRow",
            "TableCell" => $n->getType() === "header" ? "tableHeader" : "tableCell",
            default => throw new \UnexpectedValueException("Unsupported Markdown node " . $name),
        };
        if ($type === "heading") {
            $attrs["level"] = $n->getLevel();
        }
        if ($type === "listItem") {
            $marker = $n->firstChild()?->firstChild();
            if ($marker instanceof \League\CommonMark\Extension\TaskList\TaskListItemMarker) {
                $type = "taskItem";
                $attrs["checked"] = $marker->isChecked();
            }
            if (($content[0]["type"] ?? null) !== "paragraph") {
                array_unshift($content, ["type" => "paragraph"]);
            }
        }
        if ($type === "orderedList") {
            $attrs["start"] = $n->getListData()->start ?? 1;
        }
        if ($type === "bulletList" && in_array("taskItem", array_column($content, "type"))) {
            $type = "taskList";
            foreach ($content as &$item) {
                $item["type"] = "taskItem";
                $item["attrs"]["checked"] ??= false;
            }
        }
        if ($name === "TableCell") {
            $content = [["type" => "paragraph", "attrs" => ["textAlign" => $n->getAlign()], "content" => $content]];
        }
        if ($type === "blockquote" && !$content) {
            $content = [["type" => "paragraph"]];
        }
        return [array_filter(compact("type", "attrs", "content"))];
    }
}
