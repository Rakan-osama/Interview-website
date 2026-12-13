import { useQuery } from "@tanstack/react-query";
import {
  ArrowRight, BarChart3, BookOpenCheck, Brain, CalendarDays, CircleAlert, Flame, ClipboardList, CodeXml, MessagesSquare,
  Lightbulb, RefreshCw, Sparkles, Target, TrendingUp,
} from "lucide-react";
import type { CSSProperties, ReactNode } from "react";
import { Link } from "react-router-dom";
import { apiErrorMessage, apiRequest } from "../../shared/api/client";

type ScoreStatus = "not_started" | "focus" | "on_track" | "strong";
type Summary = {
  completedLessons: number; totalLessons: number; completionPercentage: number; averageScore: number;
  bookmarkedLessons: number; attemptedQuestions: number; lessonsReadyForRetry: number;
  completedPracticeSets: number; passedPracticeSets: number; practicePassRate: number | null;
  tracksStarted: number; totalTracks: number;
};
type Momentum = {
  currentStreakDays: number; activeDaysLast30: number; questionsThisWeek: number;
  questionsPreviousWeek: number; weeklyChangePercentage: number; lastActivityAt: string | null;
};
type Performance = {
  key: string; label: string; attempted: number; averageScore: number | null;
  status: ScoreStatus; recommendation: string;
};
type CompetencyProgress = {
  slug: string; title: string; completedLessons: number; totalLessons: number;
  completionPercentage: number; averageScore: number | null; evidenceLessons: number; status: ScoreStatus;
};
type TrackProgress = {
  slug: string; title: string; completedLessons: number; totalLessons: number;
  completionPercentage: number; averageScore: number | null; started: boolean;
};
type Insight = { key: string; title: string; score: number; evidence: string };
type Improvement = Insight & { kind: string; recommendation: string; href: string };
type Recommendation = { kind: string; title: string; reason: string; actionLabel: string; href: string };
type RecentAttempt = {
  id: string; kind: "practice" | "legacy"; lessonTitle: string; trackTitle: string; href: string;
  status: "in_progress" | "passed" | "needs_work" | "completed"; score: number | null;
  submittedQuestions: number | null; totalQuestions: number | null; activityAt: string;
};
type Dashboard = Summary & {
  summary: Summary; momentum: Momentum; performanceByType: Performance[]; performanceByDifficulty: Performance[];
  competencies: CompetencyProgress[]; trackProgress: TrackProgress[]; strengths: Insight[];
  improvementAreas: Improvement[]; recommendations: Recommendation[]; recentAttempts: RecentAttempt[];
  analysisBasis: { method: string; scoredQuestions: number; scoredLessons: number };
};

export default function DashboardPage() {
  const dashboard = useQuery({ queryKey: ["dashboard"], queryFn: () => apiRequest<Dashboard>("/me/dashboard"), retry: false });
  if (dashboard.isPending) return <DashboardLoading />;
  if (dashboard.isError) return <DashboardError error={dashboard.error} retry={() => void dashboard.refetch()} />;

  const data = dashboard.data;
  const primaryAction = data.recommendations[0] ?? {
    href: "/tracks", actionLabel: "Choose a learning track", title: "Start your first lesson",
    reason: "Choose a topic and create your first evidence of mastery.", kind: "next_lesson",
  };
  const activeTracks = data.trackProgress.filter((track) => track.started).slice(0, 6);
  const hasPracticeEvidence = data.analysisBasis.scoredQuestions > 0;

  return <div className="page dashboard-page">
    <header className="dashboard-hero">
      <div><span className="eyebrow">Training dashboard</span><h1>{dashboardHeadline(data)}</h1><p>{primaryAction.title}</p><Link className="button" to={primaryAction.href}>{primaryAction.actionLabel}<ArrowRight size={18} /></Link></div>
      <OverallProgress summary={data.summary} />
    </header>

    <nav className="dashboard-practice" aria-label="Interview and practice">
      <Link to="/interview-studio"><MessagesSquare /><span><strong>Interview Studio</strong><small>Start or resume a mock interview</small></span><ArrowRight /></Link>
      <Link to="/questions"><ClipboardList /><span><strong>Question bank</strong><small>Search by skill and difficulty</small></span><ArrowRight /></Link>
      <Link to="/labs"><CodeXml /><span><strong>Engineering labs</strong><small>SQL plans, code review and design</small></span><ArrowRight /></Link>
    </nav>

    <section className="dashboard-metrics" aria-label="Training summary">
      <Metric icon={<BookOpenCheck />} label="Lessons completed" value={`${data.completedLessons} / ${data.totalLessons}`} detail={`${data.completionPercentage}% of the curriculum`} />
      <Metric icon={<Target />} label="Current average" value={data.completedPracticeSets || data.averageScore ? `${formatScore(data.averageScore)}%` : "No score yet"} detail={data.completedPracticeSets ? `${data.passedPracticeSets} of ${data.completedPracticeSets} practice sets passed` : "Complete a full set to establish mastery"} />
      <Metric icon={<Brain />} label="Questions answered" value={String(data.attemptedQuestions)} detail={`${data.analysisBasis.scoredLessons} lessons with current score evidence`} />
      <Metric icon={<TrendingUp />} label="Practice pass rate" value={data.practicePassRate === null ? "No attempts yet" : `${data.practicePassRate}%`} detail={data.lessonsReadyForRetry ? `${data.lessonsReadyForRetry} ready for retry` : "No lessons currently need a retry"} />
    </section>

    <section className="momentum-strip" aria-label="Learning momentum">
      <MomentumItem icon={<Flame />} value={`${data.momentum.currentStreakDays} day${data.momentum.currentStreakDays === 1 ? "" : "s"}`} label="Current streak" />
      <MomentumItem icon={<CalendarDays />} value={String(data.momentum.activeDaysLast30)} label="Active days in 30 days" />
      <MomentumItem icon={<BarChart3 />} value={String(data.momentum.questionsThisWeek)} label="Questions this week" detail={weeklyChange(data.momentum)} />
      <MomentumItem icon={<BookOpenCheck />} value={String(data.bookmarkedLessons)} label="Saved lessons" />
    </section>

    <div className="dashboard-layout">
      <div className="dashboard-primary">
        <DashboardSection eyebrow="Action plan" title="What to do next" description="Recommendations are ordered by the strongest available evidence from your latest work.">
          <div className="recommendation-list">{data.recommendations.length ? data.recommendations.map((item, index) => <article className="recommendation-card" key={`${item.kind}:${item.title}`}><span className="recommendation-index">{index + 1}</span><div><h3>{item.title}</h3><p>{item.reason}</p><Link className="text-link" to={item.href}>{item.actionLabel}</Link></div></article>) : <EmptyAnalysis title="Your action plan starts here" text="Open a learning track and complete one practice set. The dashboard will then prioritize your next steps." action="Browse learning tracks" href="/tracks" />}</div>
        </DashboardSection>

        <DashboardSection eyebrow="Skill analysis" title="Performance by question type" description="This separates conceptual knowledge from design, debugging, and production judgment.">
          <div className="performance-list">{data.performanceByType.map((item) => <PerformanceRow key={item.key} item={item} />)}</div>
          <div className="difficulty-analysis"><h3>Performance by difficulty</h3><div>{data.performanceByDifficulty.map((item) => <article key={item.key}><span>{item.label}</span><strong>{item.averageScore === null ? "—" : `${formatScore(item.averageScore)}%`}</strong><small>{item.attempted} answered</small></article>)}</div></div>
          {!hasPracticeEvidence && <p className="analysis-note"><CircleAlert size={17} /> Scores appear after you submit practice questions.</p>}
        </DashboardSection>

        <DashboardSection eyebrow="Curriculum coverage" title="Progress by competency" description="Completion shows breadth. The score shows your current evidence of mastery in each area.">
          <div className="competency-dashboard-grid">{data.competencies.map((competency) => <Link to={`/competencies/${competency.slug}`} className="competency-dashboard-card" key={competency.slug}><div className="competency-dashboard-heading"><h3>{competency.title}</h3><StatusBadge status={competency.status} /></div><ProgressBar value={competency.completionPercentage} label={`${competency.title} completion`} /><div className="competency-dashboard-meta"><span>{competency.completedLessons} / {competency.totalLessons} lessons</span><span>{competency.averageScore === null ? "No score evidence" : `${formatScore(competency.averageScore)}% mastery`}</span></div></Link>)}</div>
        </DashboardSection>

        <DashboardSection eyebrow="Active learning" title="Track progress" description={`${data.tracksStarted} of ${data.totalTracks} tracks started. Your active tracks are shown here.`}>
          {activeTracks.length ? <div className="active-track-list">{activeTracks.map((track) => <article key={track.slug}><div><Link to={`/tracks/${track.slug}`}>{track.title}</Link><span>{track.completedLessons} / {track.totalLessons} lessons</span></div><ProgressBar value={track.completionPercentage} label={`${track.title} completion`} /></article>)}</div> : <EmptyAnalysis title="No active tracks yet" text="Choose one track and finish its lessons in order to build a clear learning sequence." action="Choose a track" href="/tracks" />}
          <Link className="text-link dashboard-section-link" to="/tracks">View all learning tracks</Link>
        </DashboardSection>
      </div>

      <aside className="dashboard-sidebar" aria-label="Progress insights">
        <DashboardSection eyebrow="Priority" title="Areas to improve" description="Only observed gaps are listed; missing practice is not treated as poor performance.">
          {data.improvementAreas.length ? <div className="insight-list">{data.improvementAreas.map((area) => <article className="improvement-card" key={area.key}><div><span>{formatScore(area.score)}%</span><h3>{area.title}</h3></div><p>{area.evidence}</p><p className="insight-advice">{area.recommendation}</p><Link className="text-link" to={area.href}>Work on this area</Link></article>)}</div> : <EmptyAnalysis title={hasPracticeEvidence ? "No measured gaps right now" : "Not enough evidence yet"} text={hasPracticeEvidence ? "Your current scored work is at or above the pass threshold. Keep practicing harder scenarios." : "Submit a full practice set and the dashboard will identify specific weak areas without guessing."} action="Continue training" href="/tracks" />}
        </DashboardSection>

        <DashboardSection eyebrow="Evidence" title="Current strengths" description="A strength appears after a score of at least 80% in a question type or competency.">
          {data.strengths.length ? <div className="strength-list">{data.strengths.map((strength) => <article key={strength.key}><Sparkles size={18} /><div><h3>{strength.title}</h3><p>{formatScore(strength.score)}% · {strength.evidence}</p></div></article>)}</div> : <p className="muted">Keep practicing. Your first evidence-backed strength will appear here after an 80% score.</p>}
        </DashboardSection>

        <DashboardSection eyebrow="History" title="Recent activity" description={data.momentum.lastActivityAt ? `Last activity ${formatRelativeDate(data.momentum.lastActivityAt)}.` : "Your submitted work will appear here."}>
          {data.recentAttempts.length ? <div className="recent-attempts">{data.recentAttempts.map((attempt) => <Link to={attempt.href} key={`${attempt.kind}:${attempt.id}`}><div><h3>{attempt.lessonTitle}</h3><p>{attempt.trackTitle} · {formatDate(attempt.activityAt)}</p></div><div className="attempt-result"><span className={`attempt-status ${attempt.status}`}>{statusLabel(attempt.status)}</span><strong>{attempt.score === null ? (attempt.totalQuestions === null ? "—" : `${attempt.submittedQuestions}/${attempt.totalQuestions}`) : `${attempt.score}%`}</strong></div></Link>)}</div> : <p className="muted">No activity yet. Start a lesson to create your training history.</p>}
        </DashboardSection>

        <details className="analysis-method"><summary>How this analysis works</summary><p>{data.analysisBasis.method}</p><p><strong>{data.analysisBasis.scoredQuestions}</strong> scored questions across <strong>{data.analysisBasis.scoredLessons}</strong> current lesson attempts.</p></details>
      </aside>
    </div>
  </div>;
}

function OverallProgress({ summary }: { summary: Summary }) {
  return <div className="overall-progress-card"><div className="progress-ring" style={{ "--dashboard-progress": `${summary.completionPercentage * 3.6}deg` } as CSSProperties} role="progressbar" aria-label="Overall curriculum completion" aria-valuemin={0} aria-valuemax={100} aria-valuenow={summary.completionPercentage}><div><strong>{summary.completionPercentage}%</strong><span>complete</span></div></div><div><span>Overall curriculum</span><strong>{summary.completedLessons} of {summary.totalLessons} lessons</strong><small>{summary.tracksStarted} tracks started</small></div></div>;
}

function Metric({ icon, label, value, detail }: { icon: ReactNode; label: string; value: string; detail: string }) {
  return <article className="dashboard-metric"><span>{icon}</span><div><p>{label}</p><strong>{value}</strong><small>{detail}</small></div></article>;
}

function MomentumItem({ icon, value, label, detail }: { icon: ReactNode; value: string; label: string; detail?: string }) {
  return <article>{icon}<div><strong>{value}</strong><span>{label}</span>{detail && <small>{detail}</small>}</div></article>;
}

function DashboardSection({ eyebrow, title, description, children }: { eyebrow: string; title: string; description: string; children: ReactNode }) {
  return <section className="dashboard-section"><header><span>{eyebrow}</span><h2>{title}</h2><p>{description}</p></header>{children}</section>;
}

function PerformanceRow({ item }: { item: Performance }) {
  const score = item.averageScore ?? 0;
  return <article className="performance-row"><div className="performance-heading"><div><h3>{item.label}</h3><span>{item.attempted} answered</span></div><strong>{item.averageScore === null ? "—" : `${formatScore(item.averageScore)}%`}</strong></div><ProgressBar value={score} label={`${item.label} average score`} empty={item.averageScore === null} />{item.status === "focus" && <p>{item.recommendation}</p>}</article>;
}

function ProgressBar({ value, label, empty = false }: { value: number; label: string; empty?: boolean }) {
  return <div className={`dashboard-progress-bar ${empty ? "empty" : ""}`} role="progressbar" aria-label={label} aria-valuemin={0} aria-valuemax={100} aria-valuenow={Math.round(value)}><span style={{ width: `${Math.max(0, Math.min(100, value))}%` }} /></div>;
}

function StatusBadge({ status }: { status: ScoreStatus }) {
  const labels: Record<ScoreStatus, string> = { not_started: "Not started", focus: "Needs focus", on_track: "On track", strong: "Strong" };
  return <span className={`score-status ${status}`}>{labels[status]}</span>;
}

function EmptyAnalysis({ title, text, action, href }: { title: string; text: string; action: string; href: string }) {
  return <div className="dashboard-empty"><Lightbulb size={21} /><h3>{title}</h3><p>{text}</p><Link className="text-link" to={href}>{action}</Link></div>;
}

function DashboardLoading() {
  return <div className="page dashboard-page" aria-busy="true" aria-label="Loading training dashboard"><div className="dashboard-skeleton hero-skeleton" /><div className="dashboard-metrics">{Array.from({ length: 4 }, (_, index) => <div className="dashboard-skeleton metric-skeleton" key={index} />)}</div><div className="dashboard-skeleton section-skeleton" /></div>;
}

function DashboardError({ error, retry }: { error: unknown; retry: () => void }) {
  return <div className="page dashboard-page"><section className="dashboard-error" role="alert"><CircleAlert size={28} /><h1>The training dashboard could not be loaded</h1><p>{apiErrorMessage(error, "We could not retrieve your progress analysis. Your saved work has not been changed.")}</p><button className="button" onClick={retry}><RefreshCw size={17} />Try again</button></section></div>;
}

function dashboardHeadline(data: Dashboard): string {
  if (data.attemptedQuestions === 0) return "Start learning";
  if (data.lessonsReadyForRetry > 0) return `${data.lessonsReadyForRetry} lesson${data.lessonsReadyForRetry === 1 ? " is" : "s are"} ready to retry`;
  if (data.averageScore >= 80) return "Keep practicing";
  return "Continue your training";
}

function weeklyChange(momentum: Momentum): string {
  if (momentum.questionsPreviousWeek === 0 && momentum.questionsThisWeek === 0) return "No activity in the last two weeks";
  if (momentum.weeklyChangePercentage === 0) return "Same as the previous week";
  return `${Math.abs(momentum.weeklyChangePercentage)}% ${momentum.weeklyChangePercentage > 0 ? "more" : "fewer"} than the previous week`;
}

function formatScore(score: number): string { return Number.isInteger(score) ? String(score) : score.toFixed(1); }
function formatDate(value: string): string { return new Intl.DateTimeFormat(undefined, { month: "short", day: "numeric", year: "numeric" }).format(new Date(value)); }
function formatRelativeDate(value: string): string {
  const days = Math.floor((Date.now() - new Date(value).getTime()) / 86_400_000);
  if (days <= 0) return "today";
  if (days === 1) return "yesterday";
  if (days < 7) return `${days} days ago`;
  return `on ${formatDate(value)}`;
}
function statusLabel(status: RecentAttempt["status"]): string { return { in_progress: "In progress", passed: "Passed", needs_work: "Needs work", completed: "Completed" }[status]; }
