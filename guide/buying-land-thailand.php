<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

// Long-form body of this guide is currently English-only. The chrome (hero,
// sidebar, callouts, FAQ) is fully bilingual. On /th/ we show a small notice
// before the body explaining that the full Thai translation is in progress —
// then the EN body, then the TH FAQ. This is honest: a partial machine
// translation would be worse than a clear "in progress" message.

$faqs = [
    ['q' => t('guide_buying.faqs.q1'), 'a' => t('guide_buying.faqs.a1')],
    ['q' => t('guide_buying.faqs.q2'), 'a' => t('guide_buying.faqs.a2')],
    ['q' => t('guide_buying.faqs.q3'), 'a' => t('guide_buying.faqs.a3')],
    ['q' => t('guide_buying.faqs.q4'), 'a' => t('guide_buying.faqs.a4')],
    ['q' => t('guide_buying.faqs.q5'), 'a' => t('guide_buying.faqs.a5')],
    ['q' => t('guide_buying.faqs.q6'), 'a' => t('guide_buying.faqs.a6')],
    ['q' => t('guide_buying.faqs.q7'), 'a' => t('guide_buying.faqs.a7')],
];

$breadcrumbs = [
    ['name' => t('guide.breadcrumb_home'),  'url' => lang_abs_url('/')],
    ['name' => t('guide.breadcrumb_guide'), 'url' => lang_abs_url('/guide/buying-land-thailand')],
];

doc_head([
    'title'       => t('guide_buying.meta_title'),
    'description' => t('guide_buying.meta_desc'),
    'keywords'    => t('guide_buying.meta_keywords'),
    'url'         => lang_abs_url('/guide/buying-land-thailand'),
    'type'        => 'article',
    'extra_head'  => schema_article([
            'title'       => t('guide_buying.meta_title'),
            'description' => t('guide_buying.meta_desc'),
            'url'         => lang_abs_url('/guide/buying-land-thailand'),
            'date'        => '2025-01-01',
            'modified'    => date('Y-m-d'),
        ]) . schema_faq($faqs) . schema_breadcrumb($breadcrumbs),
]);
?>
<style>
.guide-hero { background: var(--forest-dark); color: var(--white); padding: 72px 0; }
.guide-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: clamp(2rem, 4.5vw, 3.5rem); font-weight: 300; line-height: 1.1; margin-bottom: 16px; max-width: 720px; }
.guide-hero .meta { display: flex; gap: 20px; flex-wrap: wrap; margin-top: 24px; }
.guide-hero .meta-item { font-size: 0.75rem; color: rgba(255,255,255,0.6); display: flex; align-items: center; gap: 6px; }

.guide-layout { display: grid; grid-template-columns: 1fr 300px; gap: 64px; padding: 64px 0 96px; }
@media (max-width: 900px) { .guide-layout { grid-template-columns: 1fr; } }
@media (max-width: 640px) { .guide-hero { padding: 48px 0; } .guide-layout { padding: 40px 0 56px; gap: 40px; } }

.guide-content { max-width: 720px; }
.guide-content h2 { font-family: 'Cormorant Garamond', serif; font-size: 1.75rem; font-weight: 400; margin: 48px 0 16px; color: var(--text); }
.guide-content h3 { font-size: 1.125rem; font-weight: 700; margin: 32px 0 12px; color: var(--text); }
.guide-content p { line-height: 1.8; color: var(--text-mid); margin-bottom: 16px; font-size: 1rem; }
.guide-content ul { list-style: none; margin: 0 0 16px; display: flex; flex-direction: column; gap: 8px; }
.guide-content ul li { padding-left: 24px; position: relative; line-height: 1.7; color: var(--text-mid); }
.guide-content ul li::before { content: '→'; position: absolute; left: 0; color: var(--forest); font-weight: 700; }
.guide-content strong { color: var(--text); font-weight: 700; }
.guide-content a { color: var(--forest); text-decoration: underline; text-underline-offset: 3px; }

.callout { background: var(--cream); border-left: 3px solid var(--gold); padding: 20px 24px; margin: 32px 0; border-radius: 0 4px 4px 0; }
.callout-title { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--earth); margin-bottom: 8px; }
.callout p { margin: 0; font-size: 0.9375rem; }

.th-body-notice { background: #fff8e6; border-left: 3px solid #d97706; padding: 16px 20px; margin: 24px 0 32px; border-radius: 0 4px 4px 0; font-size: 0.9375rem; line-height: 1.7; color: #78350f; }

.guide-toc { background: var(--white); border: 1px solid var(--border); border-radius: 4px; padding: 24px; position: sticky; top: calc(var(--nav-h) + 24px); }
.guide-toc h4 { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 16px; }
.guide-toc ol { list-style: none; counter-reset: toc; display: flex; flex-direction: column; gap: 8px; }
.guide-toc li { counter-increment: toc; font-size: 0.875rem; }
.guide-toc a { color: var(--text-mid); display: flex; gap: 10px; align-items: flex-start; transition: color 0.2s; }
.guide-toc a::before { content: counter(toc)'.'; color: var(--forest); font-weight: 700; flex-shrink: 0; }
.guide-toc a:hover { color: var(--forest); }
.guide-cta { background: var(--forest-dark); color: var(--white); border-radius: 4px; padding: 24px; margin-top: 24px; text-align: center; }
.guide-cta p { font-size: 0.875rem; color: rgba(255,255,255,0.75); margin-bottom: 16px; }

.related-grid { display: grid; gap: 12px; margin-top: 48px; }
.related-link { background: var(--white); padding: 16px 20px; border-radius: 4px; border: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; transition: border-color 0.2s; }
.related-link:hover { border-color: var(--forest); }
.related-link-title { font-weight: 600; font-size: 0.9375rem; }
.related-link-arrow { color: var(--forest); font-size: 1.25rem; }
</style>

<?php nav('guide'); ?>

<div class="guide-hero">
  <div class="container">
    <nav aria-label="Breadcrumb" style="display:flex;gap:8px;font-size:0.75rem;color:rgba(255,255,255,0.5);margin-bottom:24px;flex-wrap:wrap">
      <a href="<?= lang_url('/') ?>" style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars(t('guide.breadcrumb_home')) ?></a><span>/</span>
      <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="color:rgba(255,255,255,0.8)"><?= htmlspecialchars(t('guide.breadcrumb_guide')) ?></a>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px"><?= htmlspecialchars(t('guide.eyebrow_full')) ?></p>
    <h1><?= htmlspecialchars(t('guide_buying.h1')) ?></h1>
    <p style="color:rgba(255,255,255,0.75);font-size:1.0625rem;max-width:600px;margin-top:16px"><?= htmlspecialchars(t('guide_buying.byline')) ?></p>
    <div class="meta">
      <span class="meta-item">📅 <?= htmlspecialchars(t('guide_buying.meta_updated')) ?> <?= date('F Y') ?></span>
      <span class="meta-item">⏱ <?= htmlspecialchars(t('guide_buying.meta_read')) ?></span>
      <span class="meta-item">📍 <?= htmlspecialchars(t('guide_buying.meta_focus')) ?></span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <article class="guide-content">

      <?php if (is_th()): ?>
      <div class="th-body-notice">
        <?= htmlspecialchars(t('guide_buying.th_intro_for_th_only')) ?>
      </div>
      <?php endif; ?>

      <p>Thailand's land laws can feel impenetrable for foreign buyers. The short version: <strong>you can't own freehold land in your personal name</strong> — but you absolutely can secure land legally, safely, and for the long term. Thousands of foreigners have done it. Here's exactly how.</p>

      <div class="callout">
        <div class="callout-title">The Good News</div>
        <p>A properly structured 30-year leasehold gives you the practical equivalent of ownership — you can build, rent out, sell your improvements, and live freely on your land. The land just stays in a Thai name.</p>
      </div>

      <h2 id="legal-structures">1. Legal Structures for Foreign Land Access</h2>

      <h3>Option A: 30-Year Leasehold (Most Common)</h3>
      <p>A leasehold gives you the legal right to occupy and use land for 30 years, registered at the Land Office under <strong>Civil and Commercial Code §538</strong>. Most leases include a <strong>contractual renewal clause</strong> for an additional 30 years, giving you 60-year security in practice. Note that renewal clauses do not automatically bind future owners of the land — they are personal obligations of the original lessor.</p>
      <ul>
        <li>Registered at the Land Office — legally binding against subsequent owners</li>
        <li>You can build permanent structures that belong to you (a separate "right of superficies" can be registered to make this explicit)</li>
        <li>You can sublease, sell your lease, or transfer it</li>
        <li>Lower cost and simpler than a company structure</li>
        <li>Renewal clause should be in the contract (not automatic)</li>
      </ul>
      <p><strong>Our recommendation:</strong> For most buyers looking for a home or small farm in Pai, the 30-year leasehold is the cleanest, most transparent option.</p>

      <h3>Option B: Thai Limited Company</h3>
      <p>You can set up a Thai company (min. 51% Thai shareholders) that owns the land freehold. As a director and minority shareholder, you control the company and effectively control the land.</p>
      <ul>
        <li>Company owns freehold — strongest long-term protection</li>
        <li>Requires annual accounting and tax filing</li>
        <li>Ongoing cost: ฿15,000–30,000/year in accounting fees</li>
        <li><strong>Thai shareholders must be genuine.</strong> Nominee shareholders are illegal under the Foreign Business Act B.E. 2542 (1999). Enforcement audits run periodically in tourist provinces — Pai included.</li>
      </ul>
      <p>We work with qualified lawyers in Chiang Mai who can set this up correctly. Ask us for a referral.</p>

      <h3>Option C: Usufruct</h3>
      <p>A usufruct grants you the right to use and profit from land owned by someone else, often for your lifetime (Civil and Commercial Code §1417). It can be registered at the Land Office but is less flexible than a leasehold for development purposes — and ends at your death rather than transferring.</p>

      <h2 id="title-deeds">2. Understanding Thai Title Deeds</h2>
      <p>Not all land in Thailand has equal legal protection. The type of title deed determines what you can do with the land and how securely you hold it.</p>

      <h3>Chanote (Nor Sor 4 Jor) ★★★★★</h3>
      <p>The gold standard. GPS-mapped, fully registered, exact boundary measurements. Can be freely bought, sold, mortgaged, and leased. <strong>Always insist on Chanote for any significant investment.</strong> Approximately 70% of valley plots in Pai are now chanote.</p>

      <h3>Nor Sor 3 Gor ★★★★☆</h3>
      <p>Good title — can be developed and transferred. Boundaries are surveyed but measured from aerial photographs rather than GPS-fixed monuments. Can usually be upgraded to Chanote through a Land Office process taking 6-12 months. We source both Chanote and Nor Sor 3 Gor plots.</p>

      <h3>Nor Sor 3 / Sor Por Gor ★★☆☆☆</h3>
      <p>Older, weaker titles. Avoid unless you have expert legal advice. We don't list plots with these title types. Anything below Nor Sor 3 (Sor Kor 1, Por Bor Tor 5/6) is not a title at all — only a tax or possessory document — and cannot be reliably leased.</p>

      <div class="callout">
        <div class="callout-title">Our Due Diligence Process</div>
        <p>Before any listing goes live, we visit the Land Office in Mae Hong Son to verify the title, confirm the owner's identity, check for encumbrances or mortgages, and confirm the plot boundaries on the ground. You get a full report.</p>
      </div>

      <h2 id="costs">3. Real Costs of Buying Land in Pai</h2>
      <p>Here's a realistic breakdown for a ฿1,500,000 leasehold plot:</p>

      <table style="width:100%;border-collapse:collapse;margin:16px 0 24px;font-size:0.9375rem">
        <tr style="background:var(--cream)">
          <th style="padding:12px;text-align:left;border-bottom:2px solid var(--border);font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted)">Cost Item</th>
          <th style="padding:12px;text-align:right;border-bottom:2px solid var(--border);font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted)">Amount</th>
        </tr>
        <tr><td style="padding:12px;border-bottom:1px solid var(--border)">Lease price</td><td style="padding:12px;text-align:right;border-bottom:1px solid var(--border)">฿1,500,000</td></tr>
        <tr style="background:var(--cream-dark)"><td style="padding:12px;border-bottom:1px solid var(--border)">Lease registration fee (1%)</td><td style="padding:12px;text-align:right;border-bottom:1px solid var(--border)">฿15,000</td></tr>
        <tr><td style="padding:12px;border-bottom:1px solid var(--border)">Stamp duty (0.1%)</td><td style="padding:12px;text-align:right;border-bottom:1px solid var(--border)">฿1,500</td></tr>
        <tr style="background:var(--cream-dark)"><td style="padding:12px;border-bottom:1px solid var(--border)">Legal/translation fees</td><td style="padding:12px;text-align:right;border-bottom:1px solid var(--border)">฿10,000–25,000</td></tr>
        <tr><td style="padding:12px;font-weight:700">Total approx.</td><td style="padding:12px;text-align:right;font-weight:700">฿1,526,500–1,541,500</td></tr>
      </table>

      <p>Our service is free to buyers — we're compensated by sellers via a transparent finder's fee. There is no buyer's commission.</p>

      <h2 id="process">4. The Purchase Process Step by Step</h2>
      <ul>
        <li><strong>Week 1–2:</strong> Viewings, questions, shortlisting</li>
        <li><strong>Week 2–3:</strong> Due diligence — title verification, site check, water and road assessment</li>
        <li><strong>Week 3–4:</strong> Reservation deposit (typically 10%), lease draft agreed</li>
        <li><strong>Week 4–6:</strong> Thai lawyer reviews, any structure setup (if using company)</li>
        <li><strong>Week 6–8:</strong> Land Office registration day — lease signed, fees paid, title transferred</li>
      </ul>

      <h2 id="pai-specifics">5. Pai-Specific Considerations</h2>
      <p>Pai is in Mae Hong Son Province — the most remote province in northern Thailand, ~135 km northwest of Chiang Mai via Route 1095 (the famous 762 curves). This creates some unique factors:</p>
      <ul>
        <li><strong>Seasonal road access:</strong> Some plots have limited road access in rainy season (June–October). We always note this clearly.</li>
        <li><strong>Water planning:</strong> Many plots rely on bore wells (typical depth 60-100m, ฿80,000-200,000 to drill) or rainwater. See our <a href="<?= lang_url('/guide/water-systems-pai') ?>">water systems guide</a>.</li>
        <li><strong>Solar viability:</strong> Northern Thailand averages 5.0-5.5 peak sun hours/day — excellent for off-grid solar. A 5kW + 10kWh battery system runs ฿250,000-350,000 installed. See our <a href="<?= lang_url('/guide/off-grid-solar-thailand') ?>">solar guide</a> or the deeper off-grid resource at <a href="https://www.paioffgrid.com" target="_blank" rel="noopener">paioffgrid.com</a>.</li>
        <li><strong>Land Office location:</strong> The Mae Hong Son Land Office processes all title transfers. Allow a full day for registration.</li>
      </ul>

      <h2 id="red-flags">6. Red Flags to Watch For</h2>
      <ul>
        <li>Agent can't show you the actual title deed</li>
        <li>No Land Office registration offered (verbal lease only — collapses to 3 years under §538)</li>
        <li>Seller is in a rush and discounting heavily without explanation</li>
        <li>Plot boundary doesn't match what's on the title document</li>
        <li>Agent won't visit the land with you in person</li>
        <li>No mention of seasonal water or flood history</li>
        <li>Pressure to use a "Thai company nominee" structure (illegal under Foreign Business Act)</li>
      </ul>

      <div class="callout">
        <div class="callout-title">Our Promise</div>
        <p>Every listing on our site has been personally visited. We show up at the land, not just the photos. We tell you the seasonal road situation, the water source, the flood history if any, and the neighbour situation. Our business runs on referrals — we can't afford to disappoint a buyer.</p>
      </div>

      <div class="callout" style="border-color:var(--forest)">
        <div class="callout-title">New to Pai?</div>
        <p><a href="https://www.pailiving.com" target="_blank" rel="noopener">pailiving.com</a> covers the practical side of life in Pai — visa runs, healthcare, schools, cost of living, and what it's actually like to relocate here. A useful read before committing to land.</p>
      </div>

      <h2><?= htmlspecialchars(t('guide.related_h')) ?></h2>
      <div class="related-grid">
        <a href="<?= lang_url('/guide/cost-of-living-pai-thailand') ?>" class="related-link">
          <div><div class="related-link-title">Cost of Living in Pai, Thailand — 2026 Guide</div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px">Real monthly budgets: rent, food, transport, healthcare, utilities</div></div>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/thai-lease-agreements') ?>" class="related-link">
          <div><div class="related-link-title"><?= htmlspecialchars(t('guide_stubs.thai-lease-agreements.title')) ?></div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px"><?= htmlspecialchars(t('guide.related_subline.lease')) ?></div></div>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/off-grid-solar-thailand') ?>" class="related-link">
          <div><div class="related-link-title"><?= htmlspecialchars(t('guide_stubs.off-grid-solar-thailand.title')) ?></div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px"><?= htmlspecialchars(t('guide.related_subline.solar')) ?></div></div>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/water-systems-pai') ?>" class="related-link">
          <div><div class="related-link-title"><?= htmlspecialchars(t('guide_stubs.water-systems-pai.title')) ?></div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px"><?= htmlspecialchars(t('guide.related_subline.water')) ?></div></div>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/jungle-home-construction') ?>" class="related-link">
          <div><div class="related-link-title"><?= htmlspecialchars(t('guide_stubs.jungle-home-construction.title')) ?></div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px"><?= htmlspecialchars(t('guide.related_subline.jungle')) ?></div></div>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="https://www.paioffgrid.com" class="related-link" target="_blank" rel="noopener">
          <div><div class="related-link-title">Pai Off-Grid</div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px">Solar, water, power systems — the complete off-grid resource for Pai</div></div>
          <span class="related-link-arrow">↗</span>
        </a>
        <a href="<?= lang_url('/guide/moving-to-pai-thailand') ?>" class="related-link">
          <div><div class="related-link-title">Moving to Pai, Thailand — Complete Relocation Guide</div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px">Visas, best areas, timeline, what surprises people, the land question</div></div>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="https://www.pailiving.com" class="related-link" target="_blank" rel="noopener">
          <div><div class="related-link-title">Pai Living</div><div style="font-size:0.8125rem;color:var(--text-muted);margin-top:4px">Relocating to Pai — visas, lifestyle, cost of living, community</div></div>
          <span class="related-link-arrow">↗</span>
        </a>
      </div>

    </article>

    <aside>
      <div class="guide-toc">
        <h4><?= htmlspecialchars(t('guide_buying.toc_h')) ?></h4>
        <ol>
          <li><a href="#legal-structures"><?= htmlspecialchars(t('guide_buying.toc_1')) ?></a></li>
          <li><a href="#title-deeds"><?= htmlspecialchars(t('guide_buying.toc_2')) ?></a></li>
          <li><a href="#costs"><?= htmlspecialchars(t('guide_buying.toc_3')) ?></a></li>
          <li><a href="#process"><?= htmlspecialchars(t('guide_buying.toc_4')) ?></a></li>
          <li><a href="#pai-specifics"><?= htmlspecialchars(t('guide_buying.toc_5')) ?></a></li>
          <li><a href="#red-flags"><?= htmlspecialchars(t('guide_buying.toc_6')) ?></a></li>
        </ol>
      </div>
      <div class="guide-cta">
        <p><?= htmlspecialchars(t('guide_buying.side_p')) ?></p>
        <a href="<?= lang_url('/land') ?>" class="btn btn-primary" style="width:100%;justify-content:center;margin-bottom:12px"><?= htmlspecialchars(t('guide_buying.side_browse')) ?></a>
        <a href="<?= wa_link(t('guide_buying.side_wa_msg')) ?>" class="btn btn-wa" style="width:100%;justify-content:center" target="_blank" rel="noopener">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          <?= htmlspecialchars(t('guide_buying.side_ask')) ?>
        </a>
      </div>
    </aside>

  </div>
</div>

<?php faq_section($faqs, t('guide_buying.faq_h')); ?>
<?php cta_section(t('guide_buying.cta_h'), t('guide_buying.cta_sub')); ?>
<?php footer(); ?>
<?php wa_sticky(); ?>
</body></html>
