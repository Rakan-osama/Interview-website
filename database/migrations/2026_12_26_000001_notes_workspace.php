<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create("note_collections", function (Blueprint $t) {
            $t->id();
            $t->foreignId("user_id")->constrained();
            $t->string("name", 80);
            $t->unique(["user_id", "name"]);
        });
        Schema::table("tags", fn(Blueprint $t) => $t->string("color", 7)->nullable());
        Schema::table("notes", function (Blueprint $t) {
            $t->json("content")->nullable();
            $t->unsignedSmallInteger("schema_version")->default(0);
            $t->unsignedBigInteger("revision")->default(0);
            $t->uuid("draft_key")->nullable()->unique();
            $t->longText("search_text")->nullable();
            $t->string("summary", 200)->nullable();
            $t->boolean("is_draft")->default(false);
            $t->boolean("favorite")->default(false);
            $t->boolean("archived")->default(false);
            $t->foreignId("collection_id")->nullable()->constrained("note_collections")->nullOnDelete();
            $t->index(["user_id", "is_draft", "archived", "updated_at"], "note_library");
            if (DB::getDriverName() === "mysql") {
                $t->fullText(["title", "search_text"]);
            }
        });
        Schema::create("note_legacy_sources", function (Blueprint $t) {
            $t->foreignId("note_id")->primary()->constrained();
            $t->longText("body");
            $t->longText("document")->nullable();
            $t->boolean("body_is_markdown");
        });
        Schema::create("note_revisions", function (Blueprint $t) {
            $t->id();
            $t->foreignId("note_id")->constrained();
            $t->unsignedBigInteger("revision");
            $t->json("snapshot");
            $t->string("kind", 20);
            $t->timestamp("created_at");
            $t->unique(["note_id", "revision"]);
        });
        Schema::create("note_links", function (Blueprint $t) {
            $t->foreignId("note_id")->constrained();
            $t->foreignId("target_id")->constrained("notes");
            $t->primary(["note_id", "target_id"]);
        });
        Schema::create("note_attachments", function (Blueprint $t) {
            $t->uuid("id")->primary();
            $t->foreignId("note_id")->constrained();
            $t->string("name");
            $t->string("mime");
            $t->unsignedInteger("bytes");
            $t->timestamp("created_at");
        });
        Schema::create("note_review_states", function (Blueprint $t) {
            $t->foreignId("note_id")->constrained();
            $t->uuid("block_id");
            $t->string("status", 20)->default("new");
            $t->text("personal")->nullable();
            $t->timestamp("updated_at");
            $t->primary(["note_id", "block_id"]);
        });
    }

    public function down(): void
    {
        throw new LogicException("Restore the matching verified checkpoint to preserve structured notes.");
    }
};
