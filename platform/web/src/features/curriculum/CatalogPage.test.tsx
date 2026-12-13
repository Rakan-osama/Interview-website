import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import { renderToStaticMarkup } from "react-dom/server";
import { MemoryRouter, Route, Routes } from "react-router-dom";
import { describe, expect, it } from "vitest";
import type { Track } from "../../entities/curriculum";
import CatalogPage from "./CatalogPage";
import TrackPage from "./TrackPage";

const routing: Track = {
  id: "routing", slug: "laravel-routing", title: "Laravel Routing",
  description: "Match paths and bind models.", category: "Programming",
  section: { slug: "laravel", title: "Laravel", position: 3 },
  lessons: [
    { id: "bindings", slug: "route-model-binding", legacyKey: "11-0", title: "Route model binding", objective: "Resolve a model from a path.", sortOrder: 0, practiceByDifficulty: {senior: 2, applied: 4}, completed: true },
    { id: "exam", slug: "laravel-routing-exam", legacyKey: "track-exam:laravel-routing", title: "Laravel Routing Exam", objective: "Verify routing decisions.", sortOrder: 1, completed: false, isTrackExam: true },
  ],
};

describe("curriculum navigation", () => {
  it("presents section headings in learning order and counts track exams separately", () => {
    const php: Track = {
      ...routing, id: "php", slug: "php-fundamentals", title: "PHP Core",
      section: { slug: "php", title: "PHP Fundamentals", position: 0 }, lessons: [],
    };
    const client = new QueryClient();
    client.setQueryData(["tracks"], [routing, php]);
    const html = renderToStaticMarkup(<QueryClientProvider client={client}>
      <MemoryRouter><CatalogPage /></MemoryRouter>
    </QueryClientProvider>);

    expect(html).toContain('href="#section-php"');
    expect(html).toContain('href="#section-laravel"');
    expect(html).toContain('id="heading-php"');
    expect(html).toContain('id="heading-laravel"');
    expect(html.indexOf('id="heading-php"')).toBeLessThan(html.indexOf('id="heading-laravel"'));
    expect(html).toContain("1 lesson + exam");
    expect(html).toContain('href="/questions?track=laravel-routing"');
    expect(html).toContain('href="/interview-studio?track=laravel-routing"');
    expect(html).toContain("Route model binding");
  });

  it("links to the topic exam in practice mode and counts only teaching lessons in progress", () => {
    const client = new QueryClient();
    client.setQueryData(["track", routing.slug], routing);
    const html = renderToStaticMarkup(<QueryClientProvider client={client}>
      <MemoryRouter initialEntries={[`/tracks/${routing.slug}`]}>
        <Routes><Route path="/tracks/:trackSlug" element={<TrackPage />} /></Routes>
      </MemoryRouter>
    </QueryClientProvider>);

    expect(html).toContain("<strong>1/1</strong>");
    expect(html).toContain("senior (2)");
    expect(html).toContain('href="/interview-studio?track=laravel-routing&amp;mode=sealed"');
    expect(html).toContain("<h2>Track exam</h2>");
    expect(html).toContain('href="/tracks/laravel-routing/lessons/laravel-routing-exam?tab=practice"');
  });
});
