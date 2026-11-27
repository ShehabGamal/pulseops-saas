<?php
/**
 * Front Page Template for PulseOps SaaS
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="ambient-canvas" aria-hidden="true"></div>

  <!-- =====================================================================
       GLOBAL HEADER: Logo | Product | Features | Pricing | Docs | Primary CTA
       ===================================================================== -->
  <header class="site-header">
    <div class="container navbar">
      <a href="#" class="brand-logo" aria-label="PulseOps Home">
        <span class="logo-mark">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F8FAFC" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
          </svg>
        </span>
        <span>PulseOps</span>
      </a>

      <nav aria-label="Primary Navigation">
        <ul class="nav-links">
          <li><a href="#pillars">Product</a></li>
          <li><a href="#showcase">Features</a></li>
          <li><a href="#comparison">Compare</a></li>
          <li><a href="#pricing">Pricing</a></li>
          <li><a href="#faq">Docs &amp; FAQ</a></li>
        </ul>
      </nav>

      <div class="nav-actions">
        <a href="#estimator" class="btn btn-glass btn-sm nav-signin-btn">Sign In</a>
        <a href="#estimator" class="btn btn-primary btn-sm nav-cta-btn">Start Free Trial</a>
        <button type="button" class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle Navigation Menu" aria-expanded="false">
          <svg class="icon-menu" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
          <svg class="icon-close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile & Tablet Navigation Drawer -->
    <div class="mobile-nav-drawer" id="mobile-nav-drawer" aria-hidden="true">
      <div class="container mobile-nav-inner">
        <ul class="mobile-nav-links">
          <li><a href="#pillars">Product</a></li>
          <li><a href="#showcase">Features</a></li>
          <li><a href="#comparison">Compare</a></li>
          <li><a href="#pricing">Pricing</a></li>
          <li><a href="#faq">Docs &amp; FAQ</a></li>
        </ul>
        <div class="mobile-nav-ctas">
          <a href="#estimator" class="btn btn-glass" style="width: 100%;">Sign In</a>
          <a href="#estimator" class="btn btn-primary" style="width: 100%;">Start 14-Day Free Trial</a>
        </div>
      </div>
    </div>
  </header>

  <main>
    <!-- ===================================================================
         1. HERO SECTION (Value Hook + Primary Dual CTA + Dashboard UI Preview)
         =================================================================== -->
    <section class="hero-section">
      <div class="container">
        <div class="hero-content">
          <div class="eyebrow-pill mono-badge">
            <span class="pulse-dot sky"></span>
            <span>NEW: Real-time Kubernetes Cost Allocation v3.2</span>
          </div>

          <h1 class="display-h1">
            Cut Cloud Waste by <span class="text-gradient-sky">40%</span>.<br />
            Without Slowing Down Engineering.
          </h1>

          <p class="body-large">
            PulseOps continuously monitors your container clusters, predicts memory leaks, and auto-scales idle cloud instances in real time.
          </p>

          <div class="hero-ctas">
            <a href="#estimator" class="btn btn-primary">
              <span>Start 14-Day Free Trial</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="5" y1="12" x2="19" y2="12"></line>
                <polyline points="12 5 19 12 12 19"></polyline>
              </svg>
            </a>
            <a href="#showcase" class="btn btn-glass">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="#38BDF8" stroke="#38BDF8" stroke-width="1.5">
                <polygon points="5 3 19 12 5 21 5 3"></polygon>
              </svg>
              <span>Book a 15-Min Live Demo</span>
            </a>
          </div>

          <p class="micro-trust">
            No credit card required &bull; Deploy in under 5 minutes &bull; SOC2 Type II Certified
          </p>
        </div>

        <!-- Hero Visual Container: High-Fidelity Dashboard Interface Preview -->
        <div class="hero-dashboard-wrapper">
          <div class="hero-glow-backdrop" aria-hidden="true"></div>
          <div class="hero-dashboard">
            <div class="dashboard-topbar">
              <div class="window-controls">
                <span class="window-dot red"></span>
                <span class="window-dot amber"></span>
                <span class="window-dot green"></span>
                <div class="cluster-selector mono-badge" style="margin-left: 10px;">
                  <span class="pulse-dot"></span>
                  <span>aws-us-east-1 // eks-prod-core (142 Nodes)</span>
                </div>
              </div>
              <div class="dashboard-Status-pills">
                <span class="status-chip">
                  <span class="pulse-dot"></span>
                  eBPF Collector Active (0.6% CPU)
                </span>
                <span class="status-chip warning">
                  1 Spot Failover Queued
                </span>
              </div>
            </div>

            <div class="dashboard-grid">
              <!-- Left Chart Panel: Cost Drop Curve & Real-Time Latency -->
              <div class="dash-panel">
                <div class="dash-panel-header">
                  <div>
                    <div class="dash-panel-title">Hourly Cluster Compute Spend vs. P99 Latency</div>
                    <div class="dash-panel-value">
                      <span>$11,240<span style="font-size: 0.875rem; color: var(--text-muted); font-weight: 400;">/mo projected</span></span>
                      <span class="delta-badge">&darr; -41.2% ($7,890 saved)</span>
                    </div>
                  </div>
                  <div class="mono-badge" style="color: var(--brand-primary); background: rgba(56,189,248,0.1); padding: 4px 10px; border-radius: 6px; border: 1px solid var(--border-highlight);">
                    P99 Latency: 14.2ms
                  </div>
                </div>

                <div class="chart-svg-container">
                  <svg viewBox="0 0 600 170" preserveAspectRatio="none">
                    <defs>
                      <linearGradient id="costCurveGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.35" />
                        <stop offset="100%" stop-color="#38BDF8" stop-opacity="0.0" />
                      </linearGradient>
                      <linearGradient id="emeraldGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.28" />
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0" />
                      </linearGradient>
                    </defs>
                    <!-- Horizontal Grid Lines -->
                    <line x1="0" y1="30" x2="600" y2="30" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4" />
                    <line x1="0" y1="85" x2="600" y2="85" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4" />
                    <line x1="0" y1="140" x2="600" y2="140" stroke="rgba(255,255,255,0.06)" stroke-dasharray="4 4" />

                    <!-- Baseline Unoptimized Spend (Dashed Muted) -->
                    <path d="M0,45 Q150,40 300,48 T600,42" fill="none" stroke="#64748B" stroke-width="1.5" stroke-dasharray="5 5" />

                    <!-- Optimized Cost Drop Curve -->
                    <path d="M0,45 C120,46 190,48 240,65 C300,105 360,126 600,132 L600,165 L0,165 Z" fill="url(#costCurveGrad)" />
                    <path d="M0,45 C120,46 190,48 240,65 C300,105 360,126 600,132" fill="none" stroke="#38BDF8" stroke-width="2.5" />

                    <!-- Autopilot Activation Marker -->
                    <line x1="240" y1="15" x2="240" y2="155" stroke="#10B981" stroke-width="1.5" stroke-dasharray="3 3" />
                    <circle cx="240" cy="65" r="5" fill="#10B981" />
                    <rect x="250" y="20" width="176" height="24" rx="4" fill="#111827" stroke="rgba(16,185,129,0.5)" />
                    <text x="260" y="36" fill="#10B981" font-family="JetBrains Mono" font-size="11">Autopilot Rightsizing ON</text>
                  </svg>
                </div>
              </div>

              <!-- Right Telemetry Panel: Live Cluster Node Status & Predictive Alerts -->
              <div class="dash-panel">
                <div class="dash-panel-header">
                  <div>
                    <div class="dash-panel-title">Live Telemetry &amp; Autonomous Actions</div>
                    <div class="dash-panel-value" style="font-size: 1.15rem;">
                      <span>99.998% Cluster SLA</span>
                    </div>
                  </div>
                  <span class="status-chip">&lt;0.8s Sync</span>
                </div>

                <div class="live-node-list">
                  <div class="live-node-item">
                    <div class="node-name">
                      <span class="pulse-dot"></span>
                      <span>eks-worker-spot-09a</span>
                    </div>
                    <span class="delta-badge">-39% Spot Cutover</span>
                  </div>
                  <div class="live-node-item" style="border-color: rgba(245, 158, 11, 0.35);">
                    <div class="node-name">
                      <span class="pulse-dot" style="background: var(--semantic-warning);"></span>
                      <span>redis-cache-prod-04</span>
                    </div>
                    <span style="color: var(--semantic-warning); font-family: var(--font-mono); font-size: 0.75rem;">
                      Mem Leak Predicted (14m)
                    </span>
                  </div>
                  <div class="live-node-item">
                    <div class="node-name">
                      <span class="pulse-dot"></span>
                      <span>ebs-gp3-orphaned-vol</span>
                    </div>
                    <span style="color: var(--brand-primary); font-family: var(--font-mono); font-size: 0.75rem;">
                      Reclaimed $420/mo
                    </span>
                  </div>
                  <div class="live-node-item">
                    <div class="node-name">
                      <span class="pulse-dot"></span>
                      <span>iam-role-ci-runner</span>
                    </div>
                    <span class="delta-badge">SOC2 Hardened</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         2. ENTERPRISE TRUST BAR (Customer Logos + Hard Quantifiable Stats)
         =================================================================== -->
    <section class="trust-section" aria-label="Enterprise Customer Trust">
      <div class="container">
        <p class="trust-label">Trusted by engineering teams at 1,200+ scaling tech companies</p>

        <div class="logo-grid">
          <div class="trust-logo">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 21h20L12 2z"/></svg>
            <span>VERCEL</span>
          </div>
          <div class="trust-logo">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg>
            <span>SUPABASE</span>
          </div>
          <div class="trust-logo">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><rect x="3" y="3" width="18" height="18" rx="4"/></svg>
            <span>DATADOG</span>
          </div>
          <div class="trust-logo">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M4 7h16v3H4zm0 7h16v3H4z"/></svg>
            <span>STRIPE</span>
          </div>
          <div class="trust-logo">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="9"/></svg>
            <span>CLOUDFLARE</span>
          </div>
          <div class="trust-logo">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 19 21 12 17 5 21 12 2"/></svg>
            <span>RAYCAST</span>
          </div>
        </div>

        <div class="metrics-bar">
          <div class="metric-card">
            <div class="metric-number"><span class="emerald">$42M+</span></div>
            <div class="metric-caption">Saved in annual AWS/GCP bills</div>
          </div>
          <div class="metric-card">
            <div class="metric-number"><span class="accent">99.99%</span></div>
            <div class="metric-caption">Anomaly detection accuracy</div>
          </div>
          <div class="metric-card">
            <div class="metric-number">&lt;1.2s</div>
            <div class="metric-caption">Average incident detection speed</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         3. CORE VALUE PILLARS (3-Card Bento Grid: Speed, Cost, Observability)
         =================================================================== -->
    <section id="pillars">
      <div class="container">
        <div class="section-header">
          <div class="eyebrow-pill mono-badge">Core Architecture</div>
          <h2 class="section-h2">Engineered for Autonomous Cloud Efficiency</h2>
          <p class="body-large" style="margin-top: 12px;">
            Three unified telemetry engines working at the kernel level to eliminate waste and outages simultaneously.
          </p>
        </div>

        <div class="bento-grid">
          <!-- Pillar 1: Instant Visibility -->
          <article class="bento-card">
            <div>
              <div class="bento-pillar-tag">01 // Instant Visibility</div>
              <h3 class="card-h3">Zero-Config Cluster Auto-Discovery</h3>
              <p class="body-standard">
                Deploy a single eBPF Helm chart and watch PulseOps map every pod, namespace, and stateful dependency automatically.
              </p>
            </div>
            <div class="bento-visual">
              <div style="display:flex; justify-content:space-between; margin-bottom:10px; color:var(--text-muted);">
                <span>AUTO-TAGGED TOPOLOGY</span>
                <span style="color:var(--semantic-success);">100% Mapped</span>
              </div>
              <div class="node-tag-grid">
                <div class="node-pill active">
                  <span>ns:payments</span>
                  <span style="color:var(--brand-primary);">24 pods</span>
                </div>
                <div class="node-pill active">
                  <span>ns:auth-core</span>
                  <span style="color:var(--brand-primary);">16 pods</span>
                </div>
                <div class="node-pill">
                  <span>rds:replica-02</span>
                  <span style="color:var(--semantic-success);">4.1ms</span>
                </div>
                <div class="node-pill">
                  <span>kafka:broker-1</span>
                  <span style="color:var(--semantic-success);">1.9ms</span>
                </div>
              </div>
            </div>
          </article>

          <!-- Pillar 2: Cost Elimination -->
          <article class="bento-card">
            <div>
              <div class="bento-pillar-tag">02 // Cost Elimination</div>
              <h3 class="card-h3">Automated Idle-Resource Scaling</h3>
              <p class="body-standard">
                Dynamically right-size overprovisioned containers and shift fault-tolerant workloads to Spot instances with zero downtime.
              </p>
            </div>
            <div class="bento-visual">
              <div class="rightsize-bar-row">
                <div class="rightsize-label">
                  <span>Provisioned vCPU Waste</span>
                  <span style="color:var(--semantic-success);">-42% Reclaimed</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill emerald" style="width: 58%;"></div>
                </div>
              </div>
              <div class="rightsize-bar-row">
                <div class="rightsize-label">
                  <span>Spot Instance Allocation</span>
                  <span style="color:var(--brand-primary);">78% Optimal</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill" style="width: 78%;"></div>
                </div>
              </div>
            </div>
          </article>

          <!-- Pillar 3: Incident Prevention -->
          <article class="bento-card">
            <div>
              <div class="bento-pillar-tag">03 // Incident Prevention</div>
              <h3 class="card-h3">AI-Driven Memory &amp; CPU Telemetry</h3>
              <p class="body-standard">
                Predictive ML models detect subtle memory leak trajectories and connection pool saturation 25 minutes before OOM crashes.
              </p>
            </div>
            <div class="bento-visual">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <span style="color:var(--semantic-warning);">! Threshold Forecast</span>
                <span class="status-chip warning">OOM Prevented</span>
              </div>
              <div class="rightsize-bar-row">
                <div class="rightsize-label">
                  <span>Heap Growth Velocity</span>
                  <span style="color:var(--semantic-warning);">Auto-Draining Pod</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill amber" style="width: 84%;"></div>
                </div>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         4. INTERACTIVE FEATURE SHOWCASE (Tabbed Component with 3 Variants)
         =================================================================== -->
    <section id="showcase">
      <div class="container">
        <div class="section-header">
          <div class="eyebrow-pill mono-badge">Interactive Product Tour</div>
          <h2 class="section-h2">Full-Stack Telemetry Meets Autonomous FinOps</h2>
          <p class="body-large" style="margin-top: 12px;">
            Explore how PulseOps unifies anomaly detection, cloud cost autopilot, and continuous SOC2 governance.
          </p>
        </div>

        <!-- Top Controller Bar -->
        <div class="showcase-controller-wrapper">
          <div class="showcase-controller" role="tablist" aria-label="Feature Showcase Tabs">
            <button class="tab-trigger active" role="tab" aria-selected="true" data-tab="anomaly">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
              </svg>
              <span>Smart Anomaly Alerts</span>
            </button>
            <button class="tab-trigger" role="tab" aria-selected="false" data-tab="cost">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
              </svg>
              <span>Cloud Cost Autopilot</span>
            </button>
            <button class="tab-trigger" role="tab" aria-selected="false" data-tab="compliance">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
              </svg>
              <span>Continuous Compliance</span>
            </button>
          </div>
        </div>

        <!-- Content Viewport -->
        <div class="showcase-viewport">
          <!-- TAB 1: Real-Time Anomaly Detection -->
          <div class="tab-panel active" id="tab-anomaly" role="tabpanel">
            <div class="tab-copy-col">
              <span class="tab-eyebrow">Predictive Telemetry</span>
              <h3 class="card-h3">Spot silent regressions before they degrade user experience.</h3>
              <p class="body-standard">
                PulseOps maps microservice dependencies and flags abnormal CPU spikes, memory leak patterns, and DB connection pooling bottlenecks before latency impacts customers.
              </p>
              <ul class="feature-bullets">
                <li>
                  <svg class="bullet-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><strong>Sub-second tracing:</strong> Distributed OpenTelemetry tracing across all Kubernetes pods.</span>
                </li>
                <li>
                  <svg class="bullet-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><strong>Intelligent alerting:</strong> Noise-reduction algorithms group related micro-alerts into a single incident.</span>
                </li>
              </ul>
              <div class="kpi-pill">
                <span class="pulse-dot"></span>
                <span>98.4% Alert Noise Reduction</span>
              </div>
            </div>

            <div class="tab-visual-col">
              <div class="tab-radial-glow" aria-hidden="true"></div>
              <div class="mockup-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                  <div class="mono-badge" style="color: var(--semantic-warning);">
                    INCIDENT #4092 // REDIS NODE SPIKE DETECTED
                  </div>
                  <span class="status-chip warning" id="remediation-status-badge"> Spike +310% IOPS</span>
                </div>

                <div class="timeline-item">
                  <div style="color:var(--semantic-warning); font-family:var(--font-mono); font-size:0.75rem; min-width:65px;">14:02:11</div>
                  <div>
                    <div style="color:var(--text-primary); font-weight:600; font-size:0.875rem;">redis-cache-prod-04 CPU Saturation (94.2%)</div>
                    <div style="color:var(--text-muted); font-size:0.8125rem;">Hot key contention detected on session-store shard #2</div>
                  </div>
                </div>

                <div class="timeline-item">
                  <div style="color:var(--brand-primary); font-family:var(--font-mono); font-size:0.75rem; min-width:65px;">14:02:12</div>
                  <div>
                    <div style="color:var(--text-primary); font-weight:600; font-size:0.875rem;">Affected Downstream Dependencies (3 Services)</div>
                    <div style="color:var(--text-muted); font-size:0.8125rem; font-family:var(--font-mono); margin-top:4px;">
                      checkout-api &rarr; auth-gateway &rarr; billing-worker
                    </div>
                  </div>
                </div>

                <div style="margin-top:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                  <span class="mono-badge" style="color:var(--text-secondary);">47 noisy alerts suppressed into 1 root cause</span>
                  <button type="button" class="btn btn-primary btn-sm" id="auto-remediate-btn">
                    1-Click Auto-Remediation
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 2: Automated Cost Optimization -->
          <div class="tab-panel" id="tab-cost" role="tabpanel">
            <div class="tab-copy-col">
              <span class="tab-eyebrow">Financial Operations (FinOps)</span>
              <h3 class="card-h3">Turn off wasted cloud compute automatically.</h3>
              <p class="body-standard">
                Most engineering teams overprovision instances by 35%. Our algorithms dynamically shift non-critical workloads to Spot instances and right-size containers without service disruption.
              </p>
              <ul class="feature-bullets">
                <li>
                  <svg class="bullet-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><strong>Spot orchestration:</strong> Zero-downtime failover between on-demand and spot pricing tiers.</span>
                </li>
                <li>
                  <svg class="bullet-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><strong>Unused volume cleaner:</strong> Automatically finds orphaned EBS volumes, idle load balancers, and unattached IPs.</span>
                </li>
              </ul>
              <div class="kpi-pill">
                <span class="pulse-dot"></span>
                <span>Average $4,200 Saved / Node Cluster</span>
              </div>
            </div>

            <div class="tab-visual-col">
              <div class="tab-radial-glow" aria-hidden="true"></div>
              <div class="mockup-card">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; padding-bottom:14px; border-bottom:1px solid var(--border-subtle);">
                  <div>
                    <div style="font-size:0.75rem; color:var(--text-muted); font-family:var(--font-mono);">CLUSTER OPTIMIZATION SUMMARY</div>
                    <div style="font-family:var(--font-mono); font-size:1.125rem; color:var(--text-primary); margin-top:4px;">
                      Monthly Spend: <span style="text-decoration:line-through; color:var(--text-muted);">$18,400</span> &rarr; <strong style="color:var(--semantic-success);">$11,200</strong>
                    </div>
                  </div>
                  <span class="delta-badge" style="font-size:0.875rem; padding:6px 12px;">-39% Delta</span>
                </div>

                <table class="cost-breakdown-table">
                  <thead>
                    <tr>
                      <th>Resource Group</th>
                      <th>Before</th>
                      <th>Optimized</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td style="color:var(--text-primary);">eks-compute-nodes</td>
                      <td>$12,100</td>
                      <td style="color:var(--semantic-success);">$7,400</td>
                      <td><span class="delta-badge">Spot Cutover</span></td>
                    </tr>
                    <tr>
                      <td style="color:var(--text-primary);">ebs-gp3-volumes</td>
                      <td>$3,850</td>
                      <td style="color:var(--semantic-success);">$2,150</td>
                      <td><span class="delta-badge">Orphan Purge</span></td>
                    </tr>
                    <tr>
                      <td style="color:var(--text-primary);">nat-gateway-egress</td>
                      <td>$2,450</td>
                      <td style="color:var(--semantic-success);">$1,650</td>
                      <td><span class="delta-badge">VPC Endpoint</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- TAB 3: Security & SOC2 Compliance -->
          <div class="tab-panel" id="tab-compliance" role="tabpanel">
            <div class="tab-copy-col">
              <span class="tab-eyebrow">Security &amp; Governance</span>
              <h3 class="card-h3">Continuous cloud hardening without manual audits.</h3>
              <p class="body-standard">
                Audit infrastructure drift and IAM permissions continuously against CIS Benchmarks, SOC2 Type II, and HIPAA compliance standards.
              </p>
              <ul class="feature-bullets">
                <li>
                  <svg class="bullet-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><strong>Least-privilege auditing:</strong> Identifies over-permissioned service accounts and dormant keys.</span>
                </li>
                <li>
                  <svg class="bullet-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                  <span><strong>Audit-ready reports:</strong> Export PDF evidence packages with one click for external compliance auditors.</span>
                </li>
              </ul>
              <div class="kpi-pill">
                <span class="pulse-dot"></span>
                <span>100% Automated Audit Trail</span>
              </div>
            </div>

            <div class="tab-visual-col">
              <div class="tab-radial-glow" aria-hidden="true"></div>
              <div class="mockup-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                  <div>
                    <div class="mono-badge" style="color:var(--text-muted);">COMPLIANCE HEALTH METER</div>
                    <div style="font-family:var(--font-mono); font-size:1.75rem; font-weight:700; color:var(--text-primary); margin-top:4px;">
                      Score: <span style="color:var(--semantic-success);">96/100</span>
                    </div>
                  </div>
                  <span class="status-chip" style="font-size:0.8125rem; padding:6px 14px;">
                    <span class="pulse-dot"></span>
                    SOC2 Ready
                  </span>
                </div>

                <div class="progress-track" style="height:10px; margin-bottom:18px;">
                  <div class="progress-fill emerald" style="width:96%;"></div>
                </div>

                <div class="live-node-list">
                  <div class="live-node-item">
                    <span class="node-name">&#10003; Revoked 4 dormant IAM access keys (&gt;90 days)</span>
                    <span class="delta-badge">Remediated</span>
                  </div>
                  <div class="live-node-item">
                    <span class="node-name">&#10003; Enforced TLS 1.3 across all ingress controllers</span>
                    <span class="delta-badge">Remediated</span>
                  </div>
                  <div class="live-node-item">
                    <span class="node-name">&#10003; Encrypted 12 unattached S3 state buckets</span>
                    <span class="delta-badge">Remediated</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         5. INTERACTIVE FEATURE COMPARISON MATRIX
         =================================================================== -->
    <section id="comparison">
      <div class="container">
        <div class="section-header">
          <div class="eyebrow-pill mono-badge">Head-to-Head Benchmark</div>
          <h2 class="section-h2">Why Teams Replace Legacy APM Tools</h2>
          <p class="body-large" style="margin-top: 12px;">
            Legacy observability platforms charge punitive ingestion fees to tell you what broke yesterday. PulseOps prevents it autonomously.
          </p>
        </div>

        <div class="comparison-table-wrapper">
          <div class="comparison-matrix" role="table" aria-label="Feature Comparison Table">
            <!-- Header Row -->
            <div class="matrix-row header-row" role="row">
              <div class="matrix-cell feature-name" role="columnheader">Feature / Capability</div>
              <div class="matrix-cell pulseops-col" role="columnheader">
                <span style="color:var(--brand-primary); margin-right:6px;">&#9679;</span> PulseOps
              </div>
              <div class="matrix-cell" role="columnheader">Legacy APM Platforms</div>
              <div class="matrix-cell" role="columnheader">Native AWS/GCP Console</div>
            </div>

            <!-- Row 1: Setup Time -->
            <div class="matrix-row" role="row">
              <div class="matrix-cell feature-name" role="cell">Setup Time</div>
              <div class="matrix-cell pulseops-col" role="cell" data-label="PulseOps">
                <span class="delta-badge">Under 5 minutes (Helm chart)</span>
              </div>
              <div class="matrix-cell" role="cell" data-label="Legacy APM">2&ndash;4 weeks manual config</div>
              <div class="matrix-cell" role="cell" data-label="Native Console">Native, but fragmented</div>
            </div>

            <!-- Row 2: AI Anomaly Prediction -->
            <div class="matrix-row" role="row">
              <div class="matrix-cell feature-name" role="cell">AI Anomaly Prediction</div>
              <div class="matrix-cell pulseops-col" role="cell" data-label="PulseOps">Real-time predictive ML</div>
              <div class="matrix-cell" role="cell" data-label="Legacy APM">Rule-based threshold alerts</div>
              <div class="matrix-cell" role="cell" data-label="Native Console">Static threshold alarms</div>
            </div>

            <!-- Row 3: Automated Cost Rightsizing -->
            <div class="matrix-row" role="row">
              <div class="matrix-cell feature-name" role="cell">Automated Cost Rightsizing</div>
              <div class="matrix-cell pulseops-col" role="cell" data-label="PulseOps">
                <span style="color:var(--semantic-success); font-weight:600;">&#10003; Yes (Autonomous scaling)</span>
              </div>
              <div class="matrix-cell" role="cell" data-label="Legacy APM">Add-on paid plugin</div>
              <div class="matrix-cell" role="cell" data-label="Native Console">Manual intervention only</div>
            </div>

            <!-- Row 4: Pricing Model -->
            <div class="matrix-row" role="row">
              <div class="matrix-cell feature-name" role="cell">Pricing Model</div>
              <div class="matrix-cell pulseops-col" role="cell" data-label="PulseOps">Flat per-host ($19/mo)</div>
              <div class="matrix-cell" role="cell" data-label="Legacy APM">Complex data-ingestion fees</div>
              <div class="matrix-cell" role="cell" data-label="Native Console">Unpredictable egress costs</div>
            </div>

            <!-- Row 5: Granular Tagging -->
            <div class="matrix-row" role="row">
              <div class="matrix-cell feature-name" role="cell">Granular Tagging</div>
              <div class="matrix-cell pulseops-col" role="cell" data-label="PulseOps">Automated microservice tags</div>
              <div class="matrix-cell" role="cell" data-label="Legacy APM">Manual tagging required</div>
              <div class="matrix-cell" role="cell" data-label="Native Console">Manual config per resource</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         6. CASE STUDY & SOCIAL PROOF HIGHLIGHT (Metrics-First Testimonial)
         =================================================================== -->
    <section id="case-study">
      <div class="container">
        <div class="case-study-card">
          <div>
            <div class="eyebrow-pill mono-badge" style="margin-bottom:8px;">Enterprise Case Study // FinTech Infrastructure</div>
            <blockquote class="case-quote">
              &ldquo;Within 72 hours of deploying the PulseOps Helm chart across 480 production EKS nodes, Autopilot cut our monthly AWS compute bill by 41% and caught a critical Redis memory leak before peak market open.&rdquo;
            </blockquote>
            <div class="case-author">
              <div class="author-avatar">MR</div>
              <div>
                <div style="color:var(--text-primary); font-weight:600;">Marcus Vance</div>
                <div style="color:var(--text-secondary); font-size:0.875rem;">VP of Platform Engineering, ChronosPay</div>
              </div>
            </div>
          </div>

          <div class="case-metrics-grid">
            <div class="case-stat-box">
              <div class="case-stat-val">$314K</div>
              <div style="font-size:0.875rem; color:var(--text-secondary);">Annualized AWS EKS savings</div>
            </div>
            <div class="case-stat-box">
              <div class="case-stat-val" style="color:var(--brand-primary);">4.2 min</div>
              <div style="font-size:0.875rem; color:var(--text-secondary);">Zero-restart Helm deployment</div>
            </div>
            <div class="case-stat-box">
              <div class="case-stat-val">0 Sev-1</div>
              <div style="font-size:0.875rem; color:var(--text-secondary);">OOM production outages in 12 mos</div>
            </div>
            <div class="case-stat-box">
              <div class="case-stat-val" style="color:var(--brand-primary);">98.4%</div>
              <div style="font-size:0.875rem; color:var(--text-secondary);">PagerDuty alert noise reduction</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         7. MULTI-STEP LEAD QUALIFICATION FORM ("Calculate Your Cloud Savings")
         =================================================================== -->
    <section id="estimator">
      <div class="container">
        <div class="section-header">
          <div class="eyebrow-pill mono-badge">Interactive FinOps Estimator</div>
          <h2 class="section-h2">Calculate Your Cloud Savings</h2>
          <p class="body-large" style="margin-top: 12px;">
            Configure your infrastructure scope in 30 seconds to generate a custom Kubernetes &amp; cloud rightsizing report.
          </p>
        </div>

        <div class="estimator-card">
          <!-- Progress Header -->
          <div class="progress-header">
            <div class="progress-meta">
              <span id="step-title-indicator" style="color:var(--brand-primary);">Step 1 of 3: Environment Scope</span>
              <span id="step-percent-indicator" style="color:var(--text-muted);">33% Complete</span>
            </div>
            <div class="progress-bar-track">
              <div class="progress-bar-glow" id="estimator-progress-bar"></div>
            </div>
          </div>

          <form id="savings-estimator-form" onsubmit="return false;">
            <!-- STEP 1: Environment Scope -->
            <div class="form-step active" data-step="1">
              <label class="field-label">1. Select Your Primary Cloud Provider</label>
              <div class="radio-tile-grid" role="radiogroup" aria-label="Cloud Provider">
                <div class="radio-tile selected" data-provider="AWS" tabindex="0">
                  <span class="tile-check">&#10003;</span>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#38BDF8" stroke-width="1.8"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg>
                  <span>AWS</span>
                </div>
                <div class="radio-tile" data-provider="GCP" tabindex="0">
                  <span class="tile-check">&#10003;</span>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/></svg>
                  <span>Google Cloud</span>
                </div>
                <div class="radio-tile" data-provider="Azure" tabindex="0">
                  <span class="tile-check">&#10003;</span>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 2 19 9 19 12 11 15 19 22 19 12 2"/></svg>
                  <span>Microsoft Azure</span>
                </div>
                <div class="radio-tile" data-provider="Multi-Cloud" tabindex="0">
                  <span class="tile-check">&#10003;</span>
                  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="6" rx="2"/><rect x="2" y="13" width="20" height="6" rx="2"/></svg>
                  <span>Multi-Cloud</span>
                </div>
              </div>

              <label class="field-label">2. Number of Active Cloud Hosts / Nodes</label>
              <div class="segmented-slider" role="radiogroup" aria-label="Active Cloud Nodes">
                <button type="button" class="segment-btn" data-nodes="1-25" data-savings="$1,850/mo">1&ndash;25</button>
                <button type="button" class="segment-btn selected" data-nodes="26-100" data-savings="$6,400/mo">26&ndash;100</button>
                <button type="button" class="segment-btn" data-nodes="100-500" data-savings="$24,800/mo">100&ndash;500</button>
                <button type="button" class="segment-btn" data-nodes="500+" data-savings="$78,000+/mo">500+</button>
              </div>

              <div class="live-savings-preview">
                <div>
                  <div class="mono-badge" style="color:var(--text-secondary);">ESTIMATED MONTHLY WASTE REDUCTION</div>
                  <div style="font-size:0.875rem; color:var(--text-muted);">Based on 39% median Spot &amp; container rightsizing</div>
                </div>
                <div class="mono-badge" id="estimated-savings-output" style="font-size:1.5rem; font-weight:700; color:var(--semantic-success);">
                  $6,400/mo
                </div>
              </div>

              <div class="step-nav" style="justify-content:flex-end;">
                <button type="button" class="btn btn-primary" data-next-step="2">
                  <span>Continue to Operational Bottlenecks</span>
                  <span>&rarr;</span>
                </button>
              </div>
            </div>

            <!-- STEP 2: Key Operational Bottlenecks -->
            <div class="form-step" data-step="2">
              <label class="field-label">Select Your Key Operational Bottlenecks (Select all that apply)</label>
              <div class="checkbox-pills-grid">
                <div class="checkbox-pill selected" tabindex="0">
                  <span class="pill-box">&#10003;</span>
                  <span>Unexpected monthly bills</span>
                </div>
                <div class="checkbox-pill selected" tabindex="0">
                  <span class="pill-box">&#10003;</span>
                  <span>Frequent service latency</span>
                </div>
                <div class="checkbox-pill" tabindex="0">
                  <span class="pill-box">&#10003;</span>
                  <span>Slow alerting pipelines</span>
                </div>
                <div class="checkbox-pill" tabindex="0">
                  <span class="pill-box">&#10003;</span>
                  <span>Manual compliance audits</span>
                </div>
              </div>

              <div class="step-nav">
                <button type="button" class="btn btn-glass" data-prev-step="1">&larr; Back</button>
                <button type="button" class="btn btn-primary" data-next-step="3">Continue to Report Delivery &rarr;</button>
              </div>
            </div>

            <!-- STEP 3: Contact & Report Delivery -->
            <div class="form-step" data-step="3">
              <div class="input-group">
                <label class="field-label" for="lead-name">Full Name</label>
                <input type="text" id="lead-name" class="text-input" placeholder="Alex Rivera" required />
              </div>
              <div class="input-group">
                <label class="field-label" for="lead-email">Work Email</label>
                <input type="email" id="lead-email" class="text-input" placeholder="alex@company.io" required />
              </div>
              <div class="input-group">
                <label class="field-label" for="lead-domain">Company Domain</label>
                <input type="text" id="lead-domain" class="text-input" placeholder="company.io" required />
              </div>

              <div class="step-nav" style="margin-top:24px;">
                <button type="button" class="btn btn-glass" data-prev-step="2">&larr; Back</button>
                <button type="submit" class="btn btn-primary" id="submit-estimator-btn" style="flex:1;">
                  Generate Custom Cost Optimization Plan
                </button>
              </div>
              <p class="micro-trust" style="text-align:center; margin-top:16px;">
                Instant estimate delivered to your inbox &bull; SOC2 compliant data storage
              </p>
            </div>
          </form>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         8. PRICING TIERS (Toggle: Monthly / Annual with 20% discount badge)
         =================================================================== -->
    <section id="pricing">
      <div class="container">
        <div class="section-header">
          <div class="eyebrow-pill mono-badge">Predictable Flat-Rate Pricing</div>
          <h2 class="section-h2">Zero Data Ingestion or Egress Surprise Fees</h2>
          <p class="body-large" style="margin-top: 12px;">
            Simple per-node pricing that pays for itself within the first 48 hours of automated cluster rightsizing.
          </p>
        </div>

        <div class="pricing-toggle-bar">
          <div class="billing-switch" role="group" aria-label="Billing Frequency">
            <button type="button" class="billing-option" data-billing="monthly">Monthly Billing</button>
            <button type="button" class="billing-option active" data-billing="annual">Annual Billing</button>
          </div>
          <span class="discount-pill">Save 20% Annually</span>
        </div>

        <div class="pricing-grid">
          <!-- Tier 1: Starter -->
          <div class="pricing-card">
            <div>
              <div class="mono-badge" style="color:var(--text-muted);">SEED / EARLY STAGE</div>
              <h3 class="card-h3" style="margin-top:6px;">Starter</h3>
              <div class="price-figure">
                <span class="dynamic-price" data-monthly="$24" data-annual="$19">$19</span>
                <span class="price-unit">/ host / mo</span>
              </div>
              <p class="body-standard" style="font-size:0.875rem;">Essential kernel-level observability and anomaly detection for growing clusters.</p>

              <ul class="pricing-features">
                <li><span style="color:var(--brand-primary);">&#10003;</span> Up to 25 nodes</li>
                <li><span style="color:var(--brand-primary);">&#10003;</span> Real-time anomaly alerts</li>
                <li><span style="color:var(--brand-primary);">&#10003;</span> 7-day metric retention</li>
                <li><span style="color:var(--brand-primary);">&#10003;</span> Slack &amp; PagerDuty webhooks</li>
              </ul>
            </div>
            <a href="#estimator" class="btn btn-glass" style="width:100%;">Start 14-Day Free Trial</a>
          </div>

          <!-- Tier 2: Growth (Highlighted Most Popular) -->
          <div class="pricing-card popular">
            <div class="popular-badge">MOST POPULAR</div>
            <div>
              <div class="mono-badge" style="color:var(--brand-primary);">SCALING TEAMS</div>
              <h3 class="card-h3" style="margin-top:6px;">Growth</h3>
              <div class="price-figure">
                <span class="dynamic-price" data-monthly="$49" data-annual="$39">$39</span>
                <span class="price-unit">/ host / mo</span>
              </div>
              <p class="body-standard" style="font-size:0.875rem;">Full autonomous FinOps Spot orchestration and OpenTelemetry tracing.</p>

              <ul class="pricing-features">
                <li><span style="color:var(--semantic-success);">&#10003;</span> <strong>Unlimited nodes</strong></li>
                <li><span style="color:var(--semantic-success);">&#10003;</span> <strong>Automated Spot Orchestration</strong></li>
                <li><span style="color:var(--semantic-success);">&#10003;</span> Orphaned EBS volume cleanup</li>
                <li><span style="color:var(--semantic-success);">&#10003;</span> 90-day metric retention</li>
                <li><span style="color:var(--semantic-success);">&#10003;</span> Custom OpenTelemetry pipelines</li>
              </ul>
            </div>
            <a href="#estimator" class="btn btn-primary" style="width:100%;">Deploy Growth Trial</a>
          </div>

          <!-- Tier 3: Enterprise -->
          <div class="pricing-card">
            <div>
              <div class="mono-badge" style="color:var(--text-muted);">CUSTOM SCALE</div>
              <h3 class="card-h3" style="margin-top:6px;">Enterprise</h3>
              <div class="price-figure" style="font-size:2rem; margin:24px 0 10px;">
                Custom Annual
              </div>
              <p class="body-standard" style="font-size:0.875rem;">Dedicated FinOps architecture, air-gapped deployments, and compliance SLAs.</p>

              <ul class="pricing-features">
                <li><span style="color:var(--brand-primary);">&#10003;</span> Dedicated FinOps engineer</li>
                <li><span style="color:var(--brand-primary);">&#10003;</span> Continuous SOC2/HIPAA compliance exports</li>
                <li><span style="color:var(--brand-primary);">&#10003;</span> On-premise / air-gapped deployment</li>
                <li><span style="color:var(--brand-primary);">&#10003;</span> Custom 99.99% contractual SLA</li>
              </ul>
            </div>
            <a href="#estimator" class="btn btn-glass" style="width:100%;">Contact Architecture Team</a>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         9. OBJECTION-HANDLING FAQ ACCORDION
         =================================================================== -->
    <section id="faq">
      <div class="container">
        <div class="section-header">
          <div class="eyebrow-pill mono-badge">Technical Architecture FAQ</div>
          <h2 class="section-h2">Frequently Asked Engineering Questions</h2>
        </div>

        <div class="faq-list">
          <!-- FAQ 1 -->
          <div class="faq-item open">
            <button type="button" class="faq-trigger" aria-expanded="true">
              <span>Does the PulseOps agent impact cluster CPU or memory performance?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-content" style="max-height: 200px;">
              <div class="faq-content-inner">
                No. Our eBPF-based collector runs at the kernel level, consuming less than 0.8% CPU and 45MB of RAM per node with zero application code changes.
              </div>
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>How does automated cost scaling prevent production downtime?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-content">
              <div class="faq-content-inner">
                PulseOps never terminates active pods abruptly. It analyzes 14 days of historical traffic peaks, drains nodes gracefully during low-traffic windows, and maintains instant fallback to On-Demand instances if Spot capacity fluctuates.
              </div>
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>Do you require read/write IAM permissions to our AWS or GCP console?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-content">
              <div class="faq-content-inner">
                You can start in Read-Only Telemetry Mode to view anomaly alerts and savings recommendations. Automated rightsizing only requires scoped IAM permissions when you choose to enable Autopilot.
              </div>
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="faq-item">
            <button type="button" class="faq-trigger" aria-expanded="false">
              <span>How fast can we deploy this across our staging and production clusters?</span>
              <span class="faq-icon">+</span>
            </button>
            <div class="faq-content">
              <div class="faq-content-inner">
                Deployment takes under 5 minutes via a single Helm chart or Terraform module. No sidecar containers or application restarts are required.
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================================================================
         10. FINAL HIGH-IMPACT CTA BANNER
         =================================================================== -->
    <section>
      <div class="container">
        <div class="cta-banner">
          <div class="eyebrow-pill mono-badge">Ready in Under 5 Minutes</div>
          <h2 class="section-h2" style="max-width:680px; margin:0 auto 16px;">
            Stop Paying for Idle Cloud Compute. Start Predicting Outages.
          </h2>
          <p class="body-large" style="max-width:580px; margin:0 auto 32px;">
            Join 1,200+ scaling engineering teams saving an average of 39% on AWS and Kubernetes infrastructure.
          </p>
          <div class="hero-ctas">
            <a href="#estimator" class="btn btn-primary">Start 14-Day Free Trial</a>
            <a href="#estimator" class="btn btn-glass">Book a 15-Min Live Demo</a>
          </div>
          <p class="micro-trust">
            helm install pulseops/agent --namespace pulseops-system
          </p>
        </div>
      </div>
    </section>
  </main>

  <!-- =====================================================================
       GLOBAL FOOTER
       ===================================================================== -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <a href="#" class="brand-logo" style="margin-bottom:14px;">
            <span class="logo-mark">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F8FAFC" stroke-width="2.2">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
              </svg>
            </span>
            <span>PulseOps</span>
          </a>
          <p class="body-standard" style="max-width:300px; font-size:0.875rem; margin-bottom:16px;">
            AI-driven cloud infrastructure telemetry &amp; autonomous Kubernetes FinOps platform.
          </p>
          <div class="status-chip">
            <span class="pulse-dot"></span>
            All Systems Operational (99.99% SLA)
          </div>
        </div>

        <div class="footer-col">
          <h4>Platform</h4>
          <ul>
            <li><a href="#showcase">eBPF Telemetry</a></li>
            <li><a href="#showcase">Cloud Cost Autopilot</a></li>
            <li><a href="#showcase">Spot Orchestration</a></li>
            <li><a href="#showcase">SOC2 Governance</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Developers</h4>
          <ul>
            <li><a href="#faq">Helm Chart Docs</a></li>
            <li><a href="#faq">Terraform Provider</a></li>
            <li><a href="#faq">OpenTelemetry SDK</a></li>
            <li><a href="#faq">API Reference</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Company</h4>
          <ul>
            <li><a href="#case-study">Customer Stories</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#faq">Security &amp; SOC2</a></li>
            <li><a href="#estimator">Contact FinOps</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 PulseOps Telemetry Inc. All rights reserved.</span>
        <span>SOC2 Type II Certified &bull; HIPAA Compliant &bull; ISO 27001</span>
      </div>
    </div>
  </footer>
<?php
get_footer();
