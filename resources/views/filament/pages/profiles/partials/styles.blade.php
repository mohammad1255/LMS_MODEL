<style>
    .rp-page { display:flex; flex-direction:column; gap:22px; }
    .rp-hero { position:relative; overflow:hidden; border-radius:28px; padding:34px; color:#fff; background:linear-gradient(135deg,#f59e0b 0%,#f97316 45%,#d97706 100%); box-shadow:0 18px 45px rgba(217,119,6,.24); }
    .rp-hero:after { content:""; position:absolute; width:260px; height:260px; border-radius:999px; background:rgba(255,255,255,.13); right:-80px; bottom:-120px; }
    .rp-hero-content { position:relative; z-index:1; display:flex; justify-content:space-between; align-items:center; gap:28px; }
    .rp-user { display:flex; align-items:center; gap:24px; }
    .rp-avatar { width:126px; height:126px; border-radius:28px; object-fit:cover; border:5px solid rgba(255,255,255,.45); box-shadow:0 18px 35px rgba(0,0,0,.18); }
    .rp-badges { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:12px; }
    .rp-badge-light { display:inline-flex; align-items:center; padding:7px 12px; border-radius:999px; background:rgba(255,255,255,.18); border:1px solid rgba(255,255,255,.28); color:#fff; font-size:12px; font-weight:800; }
    .rp-name { margin:0; font-size:34px; font-weight:900; line-height:1.1; }
    .rp-email { margin:8px 0 0; font-size:14px; opacity:.92; }
    .rp-meta { display:flex; flex-wrap:wrap; gap:9px; margin-top:16px; }
    .rp-meta span { padding:8px 12px; border-radius:999px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.23); font-size:13px; font-weight:700; }
    .rp-progress { min-width:260px; max-width:320px; padding:18px; border-radius:22px; background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.25); }
    .rp-progress-head { display:flex; justify-content:space-between; font-weight:900; font-size:14px; margin-bottom:10px; }
    .rp-progress-track { height:10px; border-radius:999px; background:rgba(255,255,255,.24); overflow:hidden; }
    .rp-progress-fill { height:100%; border-radius:999px; background:#fff; }
    .rp-progress-note { margin:12px 0 0; font-size:12px; line-height:1.6; opacity:.88; }
    .rp-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; }
    .rp-stat, .rp-card { background:#fff; border:1px solid #e5e7eb; border-radius:24px; padding:22px; box-shadow:0 10px 30px rgba(15,23,42,.06); }
    .dark .rp-stat, .dark .rp-card { background:#111827; border-color:rgba(255,255,255,.08); }
    .rp-stat-top { display:flex; justify-content:space-between; align-items:center; gap:12px; color:#6b7280; font-size:13px; font-weight:800; }
    .rp-icon { width:40px; height:40px; border-radius:14px; display:grid; place-items:center; font-size:20px; background:#fff7ed; }
    .rp-stat-value { margin-top:14px; font-size:34px; line-height:1; font-weight:950; color:#111827; }
    .dark .rp-stat-value, .dark .rp-card-title, .dark .rp-item-title, .dark .rp-info-value { color:#fff; }
    .rp-stat-note { margin-top:8px; color:#6b7280; font-size:12px; line-height:1.5; }
    .rp-grid { display:grid; grid-template-columns:minmax(0,2fr) minmax(320px,1fr); gap:20px; }
    .rp-grid-even { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .rp-col { display:flex; flex-direction:column; gap:20px; }
    .rp-card-header { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; margin-bottom:18px; }
    .rp-card-title { margin:0; font-size:18px; font-weight:900; color:#111827; }
    .rp-card-subtitle { margin:6px 0 0; color:#6b7280; font-size:13px; line-height:1.5; }
    .rp-list { display:flex; flex-direction:column; }
    .rp-item { display:flex; justify-content:space-between; align-items:center; gap:18px; padding:16px 0; border-top:1px solid #f1f5f9; }
    .rp-item:first-child { border-top:none; padding-top:0; }
    .rp-item:last-child { padding-bottom:0; }
    .dark .rp-item { border-color:rgba(255,255,255,.08); }
    .rp-item-title { margin:0; font-size:15px; font-weight:900; color:#111827; }
    .rp-item-subtitle { margin:6px 0 0; color:#6b7280; font-size:13px; line-height:1.5; }
    .rp-tags { display:flex; flex-wrap:wrap; justify-content:flex-end; gap:8px; }
    .rp-tag { display:inline-flex; align-items:center; padding:6px 10px; border-radius:999px; background:#f8fafc; border:1px solid #e5e7eb; color:#334155; font-size:12px; font-weight:800; }
    .rp-pill { white-space:nowrap; border-radius:999px; padding:7px 11px; font-size:12px; font-weight:900; border:1px solid #fed7aa; background:#fff7ed; color:#c2410c; }
    .rp-info-list { display:flex; flex-direction:column; gap:16px; margin-top:18px; }
    .rp-info-row { display:flex; flex-direction:column; gap:5px; }
    .rp-info-label { color:#6b7280; font-size:12px; font-weight:900; text-transform:uppercase; letter-spacing:.4px; }
    .rp-info-value { color:#111827; font-size:14px; font-weight:800; line-height:1.5; }
    .rp-checklist { display:flex; flex-direction:column; gap:10px; margin-top:18px; }
    .rp-check-row { display:flex; align-items:center; justify-content:space-between; gap:12px; border-radius:16px; background:#f8fafc; padding:12px 14px; }
    .dark .rp-check-row { background:rgba(255,255,255,.04); }
    .rp-check-label { font-size:13px; font-weight:850; color:#374151; }
    .dark .rp-check-label { color:#d1d5db; }
    .rp-empty { text-align:center; padding:34px 18px; border:1px dashed #cbd5e1; border-radius:20px; color:#64748b; }
    .rp-empty-icon { font-size:34px; margin-bottom:10px; }
    .rp-status-pending, .rp-priority-low { background:#f8fafc; color:#475569; border-color:#e2e8f0; }
    .rp-status-in_progress { background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; }
    .rp-status-in_review, .rp-priority-medium { background:#fffbeb; color:#b45309; border-color:#fde68a; }
    .rp-status-completed, .rp-done { background:#ecfdf5; color:#047857; border-color:#a7f3d0; }
    .rp-status-cancelled, .rp-priority-high, .rp-missing { background:#fef2f2; color:#b91c1c; border-color:#fecaca; }
    .rp-review-text { max-width:520px; overflow:hidden; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; }
    @media (max-width:1100px) { .rp-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .rp-grid, .rp-grid-even { grid-template-columns:1fr; } .rp-progress { max-width:none; width:100%; } .rp-hero-content { align-items:stretch; flex-direction:column; } }
    @media (max-width:700px) { .rp-hero { padding:24px; } .rp-user { flex-direction:column; align-items:flex-start; } .rp-name { font-size:28px; } .rp-stats { grid-template-columns:1fr; } .rp-item { align-items:flex-start; flex-direction:column; } .rp-tags { justify-content:flex-start; } }
</style>