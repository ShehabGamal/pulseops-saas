/**
 * PulseOps — Interactive UI Controller
 * Implements:
 * 1. Interactive Tabbed Showcase (3 Variants: Anomaly, Cost, Compliance)
 * 2. 1-Click Auto-Remediation Live Simulation
 * 3. 3-Step Cloud Savings Estimator Form & Progress Bar
 * 4. Monthly / Annual Pricing Toggle (20% Discount)
 * 5. Objection-Handling FAQ Accordion
 */

document.addEventListener('DOMContentLoaded', () => {
  /* ========================================================================
     0. Responsive Mobile Navigation Drawer Toggle
     ======================================================================== */
  const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
  const mobileNavDrawer = document.getElementById('mobile-nav-drawer');

  if (mobileMenuToggle && mobileNavDrawer) {
    mobileMenuToggle.addEventListener('click', () => {
      const isOpen = mobileNavDrawer.classList.toggle('open');
      mobileMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      mobileNavDrawer.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
    });

    // Close drawer when clicking any link inside it
    mobileNavDrawer.querySelectorAll('a').forEach((link) => {
      link.addEventListener('click', () => {
        mobileNavDrawer.classList.remove('open');
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
        mobileNavDrawer.setAttribute('aria-hidden', 'true');
      });
    });

    // Reset drawer state if viewport resizes past tablet/mobile nav breakpoint
    window.addEventListener('resize', () => {
      if (window.innerWidth > 860 && mobileNavDrawer.classList.contains('open')) {
        mobileNavDrawer.classList.remove('open');
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
        mobileNavDrawer.setAttribute('aria-hidden', 'true');
      }
    });
  }

  /* ========================================================================
     1. Interactive Tabbed Feature Showcase
     ======================================================================== */
  const tabTriggers = document.querySelectorAll('.tab-trigger');
  const tabPanels = document.querySelectorAll('.tab-panel');

  tabTriggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const targetTab = trigger.getAttribute('data-tab');

      tabTriggers.forEach((btn) => {
        const isActive = btn === trigger;
        btn.classList.toggle('active', isActive);
        btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });

      tabPanels.forEach((panel) => {
        const isMatch = panel.id === `tab-${targetTab}`;
        panel.classList.toggle('active', isMatch);
      });
    });
  });

  /* ========================================================================
     2. 1-Click Auto-Remediation Button Simulation (Tab 1)
     ======================================================================== */
  const remediateBtn = document.getElementById('auto-remediate-btn');
  const remediationBadge = document.getElementById('remediation-status-badge');

  if (remediateBtn && remediationBadge) {
    remediateBtn.addEventListener('click', () => {
      const isResolved = remediateBtn.getAttribute('data-resolved') === 'true';
      if (!isResolved) {
        remediateBtn.textContent = '✓ Auto-Remediated (Shard Rebalanced)';
        remediateBtn.style.background = 'rgba(16, 185, 129, 0.2)';
        remediateBtn.style.border = '1px solid #10B981';
        remediateBtn.style.boxShadow = 'none';
        remediationBadge.textContent = 'Resolved • 14.1ms P99';
        remediationBadge.classList.remove('warning');
        remediateBtn.setAttribute('data-resolved', 'true');
      } else {
        remediateBtn.textContent = '1-Click Auto-Remediation';
        remediateBtn.style.background = '';
        remediateBtn.style.border = '';
        remediateBtn.style.boxShadow = '';
        remediationBadge.textContent = 'Spike +310% IOPS';
        remediationBadge.classList.add('warning');
        remediateBtn.setAttribute('data-resolved', 'false');
      }
    });
  }

  /* ========================================================================
     3. Multi-Step Lead Qualification Form ("Calculate Your Cloud Savings")
     ======================================================================== */
  const steps = document.querySelectorAll('.form-step');
  const progressBar = document.getElementById('estimator-progress-bar');
  const stepTitleIndicator = document.getElementById('step-title-indicator');
  const stepPercentIndicator = document.getElementById('step-percent-indicator');

  const stepTitles = {
    1: 'Step 1 of 3: Environment Scope',
    2: 'Step 2 of 3: Key Operational Bottlenecks',
    3: 'Step 3 of 3: Contact & Report Delivery',
  };

  const stepPercents = {
    1: '33% Complete',
    2: '66% Complete',
    3: '100% Complete',
  };

  function goToStep(stepNumber) {
    steps.forEach((stepEl) => {
      const current = Number(stepEl.getAttribute('data-step'));
      stepEl.classList.toggle('active', current === stepNumber);
    });

    if (progressBar) {
      progressBar.style.width = `${(stepNumber / 3) * 100}%`;
    }
    if (stepTitleIndicator) {
      stepTitleIndicator.textContent = stepTitles[stepNumber] || '';
    }
    if (stepPercentIndicator) {
      stepPercentIndicator.textContent = stepPercents[stepNumber] || '';
    }
  }

  document.querySelectorAll('[data-next-step]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const next = Number(btn.getAttribute('data-next-step'));
      goToStep(next);
    });
  });

  document.querySelectorAll('[data-prev-step]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const prev = Number(btn.getAttribute('data-prev-step'));
      goToStep(prev);
    });
  });

  // Cloud Provider Radio Tiles
  const radioTiles = document.querySelectorAll('.radio-tile');
  radioTiles.forEach((tile) => {
    tile.addEventListener('click', () => {
      radioTiles.forEach((t) => t.classList.remove('selected'));
      tile.classList.add('selected');
    });
  });

  // Segmented Slider (Node Count)
  const segmentBtns = document.querySelectorAll('.segment-btn');
  const savingsOutput = document.getElementById('estimated-savings-output');

  segmentBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      segmentBtns.forEach((b) => b.classList.remove('selected'));
      btn.classList.add('selected');
      const savings = btn.getAttribute('data-savings');
      if (savingsOutput && savings) {
        savingsOutput.textContent = savings;
      }
    });
  });

  // Checkbox Pills (Step 2)
  const checkboxPills = document.querySelectorAll('.checkbox-pill');
  checkboxPills.forEach((pill) => {
    pill.addEventListener('click', () => {
      pill.classList.toggle('selected');
    });
  });

  // Form Submission
  const estimatorForm = document.getElementById('savings-estimator-form');
  const submitBtn = document.getElementById('submit-estimator-btn');

  if (estimatorForm && submitBtn) {
    estimatorForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const selectedProvider =
        document.querySelector('.radio-tile.selected')?.getAttribute('data-provider') || 'AWS';
      const selectedSavings = savingsOutput ? savingsOutput.textContent.trim() : '$6,400/mo';

      submitBtn.textContent = `✓ Optimization Plan Sent (${selectedProvider} • Est. ${selectedSavings} Saved)`;
      submitBtn.style.background = 'linear-gradient(135deg, #059669 0%, #10B981 100%)';
    });
  }

  /* ========================================================================
     4. Pricing Tiers Toggle (Monthly / Annual with 20% discount)
     ======================================================================== */
  const billingBtns = document.querySelectorAll('.billing-option');
  const dynamicPrices = document.querySelectorAll('.dynamic-price');

  billingBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const mode = btn.getAttribute('data-billing');
      billingBtns.forEach((b) => b.classList.toggle('active', b === btn));

      dynamicPrices.forEach((priceEl) => {
        const nextVal = priceEl.getAttribute(`data-${mode}`);
        if (nextVal) {
          priceEl.textContent = nextVal;
        }
      });
    });
  });

  /* ========================================================================
     5. Objection-Handling FAQ Accordion
     ======================================================================== */
  const faqItems = document.querySelectorAll('.faq-item');

  faqItems.forEach((item) => {
    const trigger = item.querySelector('.faq-trigger');
    const content = item.querySelector('.faq-content');

    if (trigger && content) {
      trigger.addEventListener('click', () => {
        const isOpen = item.classList.contains('open');

        // Close others
        faqItems.forEach((other) => {
          other.classList.remove('open');
          const otherTrigger = other.querySelector('.faq-trigger');
          const otherContent = other.querySelector('.faq-content');
          if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
          if (otherContent) otherContent.style.maxHeight = null;
        });

        // Toggle current
        if (!isOpen) {
          item.classList.add('open');
          trigger.setAttribute('aria-expanded', 'true');
          content.style.maxHeight = `${content.scrollHeight}px`;
        }
      });
    }
  });
});
