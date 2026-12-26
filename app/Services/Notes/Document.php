<?php
namespace App\Services\Notes;

use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class Document
{
    public const ATOMS = [
        "codePanel",
        "diagram",
        "mermaid",
        "api",
        "jsonView",
        "terminal",
        "question",
        "flashcard",
        "hiddenAnswer",
        "media",
        "attachment",
        "comparison",
    ];
    public const BLOCKS = [
        "paragraph",
        "heading",
        "horizontalRule",
        "bulletList",
        "orderedList",
        "taskList",
        "blockquote",
        "table",
        "callout",
        "toggle",
        "columns",
        ...self::ATOMS,
    ];
    public array $links = [],
        $files = [],
        $reviews = [],
        $lessons = [];
    private array $ids = [],
        $words = [],
        $preview = [];
    public function check(array $doc): self
    {
        self::ensure(
            strlen(json_encode($doc, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)) <=
                524288,
            "This note exceeds 512 KiB. Split it into smaller notes.",
        );
        $this->walk($doc, ["doc"], 0);
        return $this;
    }
    public static function ensure(bool $ok, string $message = "Unsupported or malformed note content."): void
    {
        if (!$ok) {
            throw ValidationException::withMessages(["content" => $message]);
        }
    }
    public function text(): string
    {
        return implode("\n", $this->words);
    }
    public function summary(): string
    {
        return Str::limit(Str::squish(implode(" ", $this->preview)), 120, "…");
    }
    public static function safeUrl($s, bool $image = false): bool
    {
        return is_string($s) &&
            strlen($s) <= 2048 &&
            filter_var($s, FILTER_VALIDATE_URL) &&
            in_array(
                strtolower(parse_url($s, PHP_URL_SCHEME) ?? ""),
                $image ? ["https"] : ["http", "https", "mailto"],
                true,
            );
    }
    private function walk($node, array $allowed, int $depth): void
    {
        self::ensure($depth <= 30 && is_array($node) && in_array($type = $node["type"] ?? null, $allowed, true));
        $a = $node["attrs"] ?? [];
        $children = $node["content"] ?? [];
        self::ensure(
            is_array($a) &&
                is_array($children) &&
                array_is_list($children) &&
                !array_diff(array_keys($node), ["type", "attrs", "content", "marks", "text"]),
        );
        if (in_array($type, self::BLOCKS, true)) {
            $id = $a["id"] ?? "";
            self::ensure(
                is_string($id) && Str::isUuid($id) && !isset($this->ids[$id]),
                "Each block needs its own unique ID.",
            );
            $this->ids[$id] = true;
        }
        foreach ($a as $key => $val) {
            if ($key === "data") {
                self::ensure(is_array($val) && in_array($type, [...self::ATOMS, "callout", "toggle", "table"], true));
                continue;
            }
            if ($key === "colwidth") {
                self::ensure(
                    $val === null ||
                        (is_array($val) &&
                            count($val) <= 100 &&
                            !array_filter($val, fn($w) => !is_int($w) || $w < 0 || $w > 4000)),
                );
                continue;
            }
            self::ensure(
                match ($key) {
                    "id" => is_string($val) && Str::isUuid($val),
                    "background", "foreground" => !$val || self::color($val),
                    "textAlign", "align" => in_array(
                        $val,
                        [null, "left", "center", "right", "justify", "start", "end"],
                        true,
                    ),
                    "vertical" => in_array($val, ["top", "middle", "bottom", null], true),
                    "checked" => is_bool($val),
                    "indent" => is_int($val) && $val >= 0 && $val <= 8,
                    "level" => is_int($val) && $val >= 1 && $val <= 6,
                    "start" => is_int($val),
                    "type" => in_array($val, [null, "a", "A", "i", "I", "1"], true),
                    "colspan", "rowspan" => is_int($val) && $val > 0 && $val <= 200,
                    default => false,
                },
            );
        }
        if ($type === "text") {
            self::ensure(is_string($node["text"] ?? null) && $node["text"] !== "");
            $this->words[] = $this->preview[] = $node["text"];
        }
        self::ensure(is_array($node["marks"] ?? []));
        foreach ($node["marks"] ?? [] as $mark) {
            self::ensure(
                in_array(
                    $mark["type"] ?? "",
                    ["bold", "italic", "underline", "strike", "code", "link", "textStyle", "highlight"],
                    true,
                ),
            );
            $attrs = $mark["attrs"] ?? [];
            self::ensure(is_array($attrs));
            foreach ($attrs as $k => $v) {
                self::ensure(
                    match ($k) {
                        "href" => self::safeUrl($v) || (is_string($v) && preg_match('~^/notes/[0-9]+$~D', $v)),
                        "color" => !$v || self::color($v),
                        "fontSize" => in_array($v, [null, "12px", "14px", "16px", "18px", "22px", "28px"], true),
                        "class", "title", "target", "rel" => is_null($v) || is_string($v),
                        default => false,
                    },
                );
            }
            if (($mark["type"] ?? "") === "link") {
                self::ensure(isset($attrs["href"]));
                if (preg_match('~^/notes/(\d+)$~', $attrs["href"], $m)) {
                    $this->links[] = (int) $m[1];
                }
            }
        }
        $d = $a["data"] ?? [];
        if ($type === "mermaid") {
            self::ensure(
                is_string($d["source"] ?? "") && strlen($d["source"] ?? "") <= 30000,
                "Mermaid source exceeds 30,000 bytes.",
            );
        }
        if ($type === "heading") {
            self::ensure(isset($a["level"]));
        }
        if (in_array($type, self::ATOMS)) {
            self::ensure(isset($a["data"]));
        }
        if ($type === "diagram") {
            self::ensure(isset($d["graph"]));
        }
        if ($type === "attachment") {
            self::ensure(!empty($d["file"]));
        }
        if ($type === "media") {
            self::ensure(!empty($d["file"]) || !empty($d["url"]));
        }
        if (isset($d["difficulty"])) {
            self::ensure(in_array($d["difficulty"], ["Junior", "Mid-level", "Senior"], true));
        }
        if (isset($d["method"])) {
            self::ensure(in_array($d["method"], ["GET", "POST", "PUT", "PATCH", "DELETE", "HEAD", "OPTIONS"], true));
        }
        foreach ($d as $k => $v) {
            if ($type === "diagram" && $k === "graph") {
                $this->graph($v);
                continue;
            }
            self::ensure(
                in_array(
                    $k,
                    explode(
                        " ",
                        "title description caption alt legend steps related lesson source language filename height theme wrap lines indent kind color icon method url auth headers request response codes question difficulty topic answer front back explanation personal file name width alignment left right leftTitle rightTitle mode",
                    ),
                    true,
                ) &&
                    (is_string($v) ||
                        (in_array($k, ["width", "height", "related", "lesson", "indent"]) && is_numeric($v))),
            );
            if ($k === "lesson" && $v) {
                $this->lessons[] = (int) $v;
            }
            if ($k === "icon") {
                self::ensure((bool) preg_match('/^[a-z0-9-]{1,48}$/D', $v));
            }
            if ($k === "language") {
                self::ensure((bool) preg_match('/^[a-z0-9_+#.-]{1,48}$/iD', $v));
            }
            if ($k === "color") {
                self::ensure(self::color($v));
            }
            if ($k === "related" && $v) {
                $this->links[] = (int) $v;
            }
            if ($k === "file" && $v) {
                self::ensure(is_string($v) && Str::isUuid($v));
                $this->files[] = $v;
            }
            if ($type === "media" && $k === "url" && $v) {
                self::ensure(self::safeUrl($v, true), "Images require an HTTPS URL.");
            }
            if (is_string($v) && !in_array($k, ["file", "color", "icon", "theme", "alignment"])) {
                $this->words[] = $v;
                if (in_array($k, ["title", "question", "front", "caption", "description"])) {
                    $this->preview[] = $v;
                }
            }
        }
        if (
            in_array($type, ["question", "flashcard", "hiddenAnswer"]) ||
            ($type === "callout" && ($d["kind"] ?? "") === "Definition")
        ) {
            $this->reviews[$id] = $node;
        }
        $next = match ($type) {
            "doc", "blockquote", "callout", "toggle", "column" => self::BLOCKS,
            "columns" => ["column"],
            "paragraph", "heading" => ["text", "hardBreak"],
            "bulletList", "orderedList" => ["listItem"],
            "taskList" => ["taskItem"],
            "listItem", "taskItem", "tableHeader", "tableCell" => self::BLOCKS,
            "table" => ["tableRow"],
            "tableRow" => ["tableCell", "tableHeader"],
            default => [],
        };
        if ($type === "columns") {
            self::ensure(count($children) >= 2 && count($children) <= 4);
        }
        if (in_array($type, ["listItem", "taskItem"])) {
            self::ensure(($children[0]["type"] ?? "") === "paragraph");
        }
        if ($next && !in_array($type, ["paragraph", "heading"])) {
            self::ensure(count($children) > 0);
        }
        if ($type === "table") {
            self::ensure(count($children) <= 500);
            foreach ($children as $row) {
                self::ensure(is_array($row["content"] ?? null));
                $width = 0;
                foreach ($row["content"] as $cell) {
                    $span = $cell["attrs"]["colspan"] ?? 1;
                    self::ensure(is_int($span));
                    $width += $span;
                }
                self::ensure($width <= 100, "Tables support up to 100 columns.");
            }
        }
        if ($type === "tableRow") {
            self::ensure(count($children) <= 100);
        }
        foreach ($children as $child) {
            $this->walk($child, $next, $depth + 1);
        }
    }
    private static function color($v): bool
    {
        return is_string($v) && preg_match('/^#[a-f0-9]{6}$/iD', $v);
    }
    private function graph($g): void
    {
        self::ensure(
            is_array($g) &&
                is_array($g["nodes"] ?? null) &&
                is_array($g["edges"] ?? null) &&
                count($g["nodes"]) <= 250 &&
                count($g["edges"]) <= 500,
            "Use at most 250 nodes and 500 connections.",
        );
        $ids = [];
        foreach ([...$g["nodes"], ...$g["edges"]] as $item) {
            self::ensure(
                is_array($item) &&
                    is_string($item["id"] ?? null) &&
                    Str::isUuid($item["id"]) &&
                    !isset($ids[$item["id"]]),
            );
            $ids[$item["id"]] = true;
            foreach ($item as $key => $value) {
                self::ensure(
                    match ($key) {
                        "id", "source", "target", "parent" => is_string($value) && Str::isUuid($value),
                        "x", "y", "width", "height" => (is_int($value) || is_float($value)) && abs($value) < 100000,
                        "color", "stroke" => self::color($value),
                        "label", "shape", "style", "from", "to" => is_string($value) && strlen($value) < 4096,
                        default => false,
                    },
                );
            }
            $this->words[] = $item["label"] ?? "";
        }
        self::ensure(array_is_list($g["nodes"]) && array_is_list($g["edges"]));
        $parents = [];
        foreach ($g["nodes"] as $n) {
            self::ensure(
                isset(
                    $n["shape"],
                    $n["width"],
                    $n["height"],
                    $n["x"],
                    $n["y"],
                    $n["label"],
                    $n["color"],
                    $n["stroke"],
                ) &&
                    $n["width"] > 0 &&
                    $n["height"] > 0,
            );
            $parents[$n["id"]] = $n["parent"] ?? null;
        }
        foreach ($parents as $key => $parent) {
            $seen = [$key => true];
            while ($parent) {
                self::ensure(array_key_exists($parent, $parents) && !isset($seen[$parent]));
                $seen[$parent] = true;
                $parent = $parents[$parent];
            }
        }
        $nodes = array_column($g["nodes"], "id");
        foreach ($g["edges"] as $e) {
            self::ensure(
                in_array($e["source"] ?? null, $nodes, true) && in_array($e["target"] ?? null, $nodes, true),
            );
        }
    }
}
