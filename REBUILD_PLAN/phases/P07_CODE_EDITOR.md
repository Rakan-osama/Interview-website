# P07 — Code editor

Prerequisite: P06 closed with evidence.

## Steps

### P07-S01
- [ ] Integrate shared CodeMirror 6 or lightweight equivalent as local static assets; document any maintenance-only bundling.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P07-S02
- [ ] Use language modes for PHP, SQL, HTML, CSS, JS, JSON, XML, YAML, Bash, PowerShell and Dockerfile; replace substantial plain code blocks everywhere.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P07-S03
- [ ] Implement copy, edit, reset, line numbers, indentation, read-only mode and responsive layout; lazy initialize editors.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P07-S04
- [ ] Evaluate isolated PHP execution on Windows; never eval or execute arbitrary code inside Laravel; require isolated filesystem, identity, network, secrets and resource limits.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P07-S05
- [ ] If isolation cannot be demonstrated, disable Run and show verified expected output and local execution instructions; document blocker explicitly.
- Evidence: record changed files, commands/results and remaining risks in tracker.

### P07-S06
- [ ] Test escaping, output rendering, editor behavior and isolation if enabled.
- Evidence: record changed files, commands/results and remaining risks in tracker.

## Exit gate
Shared editor everywhere; no unsafe execution or mandatory extra runtime.

Run relevant regression tests; update tracker and decision log. Do not mark complete on implementation alone. Commit a recoverable checkpoint.
