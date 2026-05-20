<?php
require_once __DIR__ . '/../src/lib/config.php';
require_once __DIR__ . '/../src/lib/i18n.php';
require_once __DIR__ . '/../src/lib/seo.php';
require_once __DIR__ . '/../src/components/layout.php';

$slug = 'moving-to-pai-thailand';

$faqs = [
    [
        'q' => 'How long does it take to drive from Chiang Mai to Pai?',
        'a' => 'The drive on Highway 1095 takes 2.5–3.5 hours depending on your pace. The road has 762 curves through mountain jungle — scenic and well-maintained but not a road you rush. First-time drivers often take 4+ hours. By minivan from Chiang Mai\'s Arcade Bus Terminal: 3–3.5 hours, ฿150–200 one-way. The government bus is slightly slower (4–4.5 hours) and cheaper (฿120–150). There is no rail link to Pai.',
    ],
    [
        'q' => 'Do I need a Thai visa to live in Pai long-term?',
        'a' => 'Yes. Options for long-term legal stay: (1) Non-Immigrant B visa if you work or run a registered business in Thailand — requires a Thai company or work permit. (2) Non-Immigrant O-A (retirement visa) — requires proof of ฿800,000 in a Thai bank or monthly income of ฿65,000+, and you must be 50+. (3) Thailand LTR (Long-Term Resident) visa — for remote workers, retirees, and investors meeting income thresholds. (4) Tourist visa runs — common but increasingly restricted; immigration in Chiang Mai is stricter than border crossings. A Thai spouse who is a citizen simplifies things significantly (Non-Immigrant O).',
    ],
    [
        'q' => 'Is Pai safe to live in?',
        'a' => 'Pai is very safe by any standard. Violent crime is extremely rare. Petty theft exists but is uncommon — most residents leave motorbike helmets on their bikes and don\'t think twice. The biggest safety considerations are practical: motorbike accidents on mountain roads (the curves of Highway 1095 demand respect, especially in rain), flash flooding during rainy season in low-lying areas near the Pai River, and occasional road closures due to landslides. None of these are reasons to avoid Pai — just to drive carefully and check land elevation before buying.',
    ],
    [
        'q' => 'What are the best areas to live in Pai?',
        'a' => 'Pai Town centre: walkable, social, close to everything — best for newcomers. Ban Santichon (Chinese Village area, 4km west): quieter, cooler elevation, popular with long-term expats. Mae Yen Valley (east): rural, scenic, good land options, 10–15 min from town. Wang Nam Khiao (south): flatter, more farmland character, cheaper land. Mae Hi (north): very quiet, close to the hot springs, genuine Thai village feel. Most long-term residents end up outside town on land — the combination of town access within 10 minutes and genuine rural quiet is Pai\'s greatest appeal.',
    ],
    [
        'q' => 'Can I work remotely from Pai, Thailand?',
        'a' => 'Yes — many residents do. Fibre internet (100–500 Mbps) reaches most of Pai town and many suburban areas. 4G/5G mobile coverage is adequate in the valley. Cafés with reliable wifi are plentiful. The practical constraints are time zones (GMT+7 works well for European afternoons and US mornings), and the occasional power cut during heavy storms (a UPS or small battery backup solves this). Thailand\'s LTR Visa (Long-Term Resident) specifically includes a "Digital Nomad" category for remote workers with foreign-sourced income above $80,000/year.',
    ],
    [
        'q' => 'How is healthcare in Pai for expats?',
        'a' => 'Pai Hospital handles primary care, basic emergencies, and minor procedures. There are also several private clinics in town. For anything beyond primary care — surgery, specialist consultations, serious diagnostics — you go to Chiang Mai (2.5–3 hours). Chiang Mai Ram and Bangkok Hospital Chiang Mai are both excellent private hospitals with English-speaking staff. International health insurance is essential; a single serious condition without it could cost ฿100,000–500,000+.',
    ],
    [
        'q' => 'Is Pai good for families with children?',
        'a' => 'It depends entirely on your priorities. Pai has a small bilingual (Thai/English) private school and Thai government schools — adequate for primary age but not a full international school curriculum. Most expat families with school-age children either homeschool, use online international curriculum, or base in Chiang Mai for schooling and spend time in Pai during breaks. For families with pre-school children or those committed to homeschooling, Pai is wonderful — nature, space, safety, community.',
    ],
];

if (is_th()) {
    $faqs = [
        ['q' => 'ขับรถจากเชียงใหม่ถึงปายใช้เวลานานแค่ไหน?',
         'a' => 'เส้นทางบนทางหลวง 1095 ใช้เวลา 2.5–3.5 ชั่วโมงขึ้นอยู่กับจังหวะการขับ ถนนมี 762 โค้งผ่านป่าเขา ทัศนียภาพสวยงามและดูแลดีแต่ไม่ใช่ถนนที่ควรรีบร้อน ผู้ขับขี่ครั้งแรกมักใช้เวลา 4+ ชั่วโมง รถตู้จากอาเขตเชียงใหม่: 3–3.5 ชั่วโมง ราคา 150–200 บาท รถบัสของรัฐช้ากว่าเล็กน้อย (4–4.5 ชั่วโมง) ราคา 120–150 บาท ไม่มีรถไฟไปปาย'],
        ['q' => 'ต้องมีวีซ่าไทยเพื่ออยู่ในปายระยะยาวไหม?',
         'a' => 'ใช่ ตัวเลือกสำหรับการพำนักระยะยาวอย่างถูกกฎหมาย: (1) วีซ่า Non-Immigrant B หากทำงานหรือดำเนินธุรกิจในไทย (2) วีซ่า Non-Immigrant O-A (วีซ่าเกษียณ) — ต้องมีเงินในบัญชีไทย 800,000 บาทหรือรายได้ต่อเดือน 65,000 บาท และอายุ 50 ปีขึ้นไป (3) วีซ่า LTR — สำหรับผู้ทำงานระยะไกล ผู้เกษียณ และนักลงทุน (4) การต่อวีซ่าท่องเที่ยว — ยังพบได้แต่มีการจำกัดมากขึ้น'],
        ['q' => 'ปายปลอดภัยสำหรับการอยู่อาศัยไหม?',
         'a' => 'ปายปลอดภัยมากตามมาตรฐานใดก็ตาม อาชญากรรมรุนแรงพบน้อยมาก สิ่งที่ต้องระวังในทางปฏิบัติ: อุบัติเหตุมอเตอร์ไซค์บนถนนภูเขา น้ำท่วมในฤดูฝนในพื้นที่ราบลุ่มใกล้แม่น้ำปาย และถนนปิดเป็นครั้งคราวจากดินถล่ม ขับขี่อย่างระมัดระวังและตรวจสอบระดับความสูงของที่ดินก่อนซื้อ'],
        ['q' => 'พื้นที่ที่ดีที่สุดในการอยู่อาศัยในปายคือที่ไหน?',
         'a' => 'ใจกลางเมืองปาย: เดินสะดวก มีกิจกรรม เหมาะสำหรับผู้ย้ายมาใหม่ บ้านสันติชล (4 กม. ทางตะวันตก): เงียบสงบ อากาศเย็น นิยมในหมู่ชาวต่างชาติระยะยาว หุบเขาแม่เย็น (ทางตะวันออก): ชนบท ทัศนียภาพสวย ตัวเลือกที่ดินดี 10–15 นาทีจากตัวเมือง วังน้ำเขียว (ทางใต้): ราบเรียบกว่า ที่ดินราคาถูกกว่า แม่ฮ่อง (ทางเหนือ): สงบมาก ใกล้น้ำพุร้อน บรรยากาศหมู่บ้านไทยแท้'],
        ['q' => 'ทำงานออนไลน์จากปายได้ไหม?',
         'a' => 'ได้ — หลายคนทำ อินเทอร์เน็ตไฟเบอร์ (100–500 Mbps) ครอบคลุมส่วนใหญ่ของตัวเมืองและหลายพื้นที่ชานเมือง สัญญาณ 4G/5G เพียงพอในหุบเขา คาเฟ่ WiFi มีมากมาย ประเทศไทยมีวีซ่า LTR หมวด Digital Nomad สำหรับผู้ทำงานระยะไกลที่มีรายได้จากต่างประเทศเกิน $80,000/ปี'],
        ['q' => 'การดูแลสุขภาพในปายสำหรับชาวต่างชาติเป็นอย่างไร?',
         'a' => 'โรงพยาบาลปายรองรับการดูแลเบื้องต้นและฉุกเฉินพื้นฐาน มีคลินิกเอกชนหลายแห่งในตัวเมือง สำหรับกรณีที่ซับซ้อนกว่า — ผ่าตัด ปรึกษาผู้เชี่ยวชาญ วินิจฉัยโรคร้ายแรง — ต้องไปเชียงใหม่ (2.5–3 ชั่วโมง) โรงพยาบาลรามเชียงใหม่และ Bangkok Hospital เชียงใหม่ดีเยี่ยมและมีเจ้าหน้าที่พูดภาษาอังกฤษ ประกันสุขภาพระหว่างประเทศจำเป็นมาก'],
        ['q' => 'ปายเหมาะสำหรับครอบครัวที่มีเด็กไหม?',
         'a' => 'ขึ้นอยู่กับลำดับความสำคัญของคุณ ปายมีโรงเรียนเอกชน 2 ภาษา (ไทย/อังกฤษ) และโรงเรียนรัฐบาล — เพียงพอสำหรับระดับประถมแต่ไม่ใช่หลักสูตรนานาชาติเต็มรูปแบบ ครอบครัวชาวต่างชาติส่วนใหญ่ที่มีบุตรวัยเรียนเลือกเรียนที่บ้านหรือพักเชียงใหม่เพื่อการศึกษา สำหรับครอบครัวที่มุ่งมั่นสอนที่บ้าน ปายยอดเยี่ยม — ธรรมชาติ พื้นที่ ความปลอดภัย และชุมชนดี'],
    ];
}

$breadcrumbs = [
    ['name' => is_th() ? 'หน้าแรก' : 'Home',           'url' => lang_abs_url('/')],
    ['name' => is_th() ? 'คู่มือ' : 'Guides',          'url' => lang_abs_url('/guide/buying-land-thailand')],
    ['name' => is_th() ? 'ย้ายมาปาย' : 'Moving to Pai','url' => lang_abs_url('/guide/' . $slug)],
];

$meta_title = is_th()
    ? 'ย้ายมาปาย ประเทศไทย — คู่มือการย้ายถิ่นฐานฉบับสมบูรณ์ 2569'
    : 'Moving to Pai Thailand — Complete Relocation Guide 2026';
$meta_desc = is_th()
    ? 'ทุกสิ่งที่ต้องรู้ก่อนย้ายมาปาย ประเทศไทย วีซ่า พื้นที่ที่ดีที่สุด การเดินทางจากเชียงใหม่ ที่พัก โรงเรียน และสิ่งที่ไม่มีใครบอกคุณก่อนมาถึง'
    : 'Everything you need to know before moving to Pai, Thailand. Visas, best areas, getting here from Chiang Mai and Bangkok, housing, schools, and what nobody tells you.';

doc_head([
    'title'       => $meta_title,
    'description' => $meta_desc,
    'keywords'    => 'moving to Pai Thailand, relocate Pai Thailand, living in Pai Thailand, Pai Thailand expat, move from Chiang Mai to Pai, Pai Thailand guide, retire Pai Thailand',
    'url'         => lang_abs_url('/guide/' . $slug),
    'type'        => 'article',
    'extra_head'  => schema_article([
                        'title'       => $meta_title,
                        'description' => $meta_desc,
                        'url'         => lang_abs_url('/guide/' . $slug),
                        'date'        => '2026-01-01',
                        'modified'    => date('Y-m-d'),
                     ])
                     . schema_faq($faqs)
                     . schema_breadcrumb($breadcrumbs)
                     . schema_speakable(['h1', '.guide-lede', '.faq-answer']),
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
.guide-content h2 { font-family: 'Cormorant Garamond', serif; font-size: 1.75rem; font-weight: 400; margin: 48px 0 16px; color: var(--text); padding-top: 16px; border-top: 1px solid var(--border); }
.guide-content h3 { font-size: 1.0625rem; font-weight: 700; margin: 28px 0 10px; color: var(--text); }
.guide-content p { line-height: 1.85; color: var(--text-mid); margin-bottom: 16px; font-size: 1rem; }
.guide-content ul { list-style: none; margin: 0 0 20px; display: flex; flex-direction: column; gap: 8px; }
.guide-content ul li { padding-left: 24px; position: relative; line-height: 1.7; color: var(--text-mid); }
.guide-content ul li::before { content: '→'; position: absolute; left: 0; color: var(--forest); font-weight: 700; }
.guide-content strong { color: var(--text); font-weight: 700; }
.guide-content a { color: var(--forest); text-decoration: underline; text-underline-offset: 3px; }

.callout { background: var(--cream); border-left: 3px solid var(--gold); padding: 20px 24px; margin: 28px 0; border-radius: 0 4px 4px 0; }
.callout-title { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--earth); margin-bottom: 8px; }
.callout p { margin: 0; font-size: 0.9375rem; line-height: 1.75; }
.callout a { color: var(--forest); font-weight: 600; }

.area-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin: 24px 0; }
@media (max-width: 600px) { .area-grid { grid-template-columns: 1fr; } }
.area-card { background: var(--white); border: 1px solid var(--border); border-radius: 4px; padding: 20px; }
.area-card h4 { font-size: 0.9375rem; font-weight: 700; color: var(--text); margin-bottom: 6px; }
.area-card .area-tag { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--forest); margin-bottom: 10px; display: block; }
.area-card p { font-size: 0.875rem; color: var(--text-mid); line-height: 1.65; margin: 0; }

.checklist { background: var(--cream); border-radius: 4px; padding: 24px 28px; margin: 28px 0; }
.checklist h4 { font-size: 0.8125rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--earth); margin-bottom: 16px; }
.checklist ul { list-style: none; margin: 0; display: flex; flex-direction: column; gap: 10px; }
.checklist li { display: flex; align-items: flex-start; gap: 10px; font-size: 0.9375rem; color: var(--text-mid); line-height: 1.6; }
.checklist li::before { content: '☐'; color: var(--forest); font-size: 1rem; flex-shrink: 0; margin-top: 1px; }

.timeline { display: flex; flex-direction: column; gap: 0; margin: 24px 0; }
.timeline-item { display: flex; gap: 20px; padding-bottom: 28px; position: relative; }
.timeline-item:last-child { padding-bottom: 0; }
.timeline-num { width: 32px; height: 32px; background: var(--forest-dark); color: var(--white); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.8125rem; font-weight: 700; flex-shrink: 0; }
.timeline-item::before { content: ''; position: absolute; left: 15px; top: 32px; bottom: 0; width: 2px; background: var(--border); }
.timeline-item:last-child::before { display: none; }
.timeline-body h4 { font-weight: 700; font-size: 0.9375rem; color: var(--text); margin-bottom: 4px; }
.timeline-body p { font-size: 0.875rem; color: var(--text-mid); line-height: 1.65; margin: 0; }

.faq-block { margin-top: 48px; padding-top: 48px; border-top: 1px solid var(--border); }
.faq-item { margin-bottom: 32px; padding-bottom: 32px; border-bottom: 1px solid var(--border); }
.faq-item:last-child { border-bottom: none; margin-bottom: 0; }
.faq-q { font-size: 1.125rem; font-weight: 700; color: var(--text); margin-bottom: 10px; }
.faq-answer { line-height: 1.8; color: var(--text-mid); }

.guide-toc { background: var(--white); border: 1px solid var(--border); border-radius: 4px; padding: 24px; position: sticky; top: calc(var(--nav-h) + 24px); }
.guide-toc h4 { font-size: 0.7rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 16px; }
.guide-toc ol { list-style: none; counter-reset: toc; display: flex; flex-direction: column; gap: 8px; }
.guide-toc li { counter-increment: toc; font-size: 0.875rem; }
.guide-toc a { color: var(--text-mid); display: flex; gap: 10px; align-items: flex-start; transition: color 0.2s; text-decoration: none; }
.guide-toc a::before { content: counter(toc)'.'; color: var(--forest); font-weight: 700; flex-shrink: 0; }
.guide-toc a:hover { color: var(--forest); }
.guide-cta { background: var(--forest-dark); color: var(--white); border-radius: 4px; padding: 24px; margin-top: 24px; text-align: center; }
.guide-cta p { font-size: 0.875rem; color: rgba(255,255,255,0.75); margin-bottom: 16px; }

.related-grid { display: grid; gap: 12px; margin-top: 48px; }
.related-link { background: var(--white); padding: 16px 20px; border-radius: 4px; border: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; transition: border-color 0.2s; text-decoration: none; }
.related-link:hover { border-color: var(--forest); }
.related-link-title { font-weight: 600; font-size: 0.9375rem; color: var(--text); }
.related-link-arrow { color: var(--forest); font-size: 1.25rem; }
</style>

<?php nav('guide'); ?>

<div class="guide-hero">
  <div class="container">
    <nav aria-label="Breadcrumb" style="display:flex;gap:8px;font-size:0.75rem;color:rgba(255,255,255,0.5);margin-bottom:24px;flex-wrap:wrap">
      <a href="<?= lang_url('/') ?>" style="color:rgba(255,255,255,0.5)">Home</a><span>/</span>
      <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="color:rgba(255,255,255,0.5)">Guides</a><span>/</span>
      <span style="color:rgba(255,255,255,0.8)">Moving to Pai</span>
    </nav>
    <p class="eyebrow" style="color:var(--gold);margin-bottom:16px"><?= is_th() ? 'คู่มือการย้ายถิ่นฐาน' : 'Relocation Guide' ?></p>
    <h1><?= is_th() ? 'ย้ายมาปาย ประเทศไทย<br><span style="font-weight:200">สิ่งที่ไม่มีใครบอกคุณ</span>' : 'Moving to Pai, Thailand<br><span style="font-weight:200">What Nobody Tells You</span>' ?></h1>
    <p class="guide-lede" style="color:rgba(255,255,255,0.75);font-size:1.0625rem;max-width:640px;margin-top:16px"><?= is_th() ? 'วีซ่า เส้นทางขับรถขึ้นเขา พื้นที่ที่ดีที่สุด สิ่งที่ทำให้คนประหลาดใจ และวิธีทำให้ปายเป็นฐานระยะยาวที่ได้ผลจริง — จากคนที่อาศัยอยู่ที่นี่' : 'Visas, the drive up, the best areas, what surprises people, and how to make Pai actually work as a long-term base — from people who live here.' ?></p>
    <div class="meta">
      <span class="meta-item">📅 <?= is_th() ? 'อัปเดต ' . date('F Y') : 'Updated ' . date('F Y') ?></span>
      <span class="meta-item">⏱ <?= is_th() ? 'อ่าน 14 นาที' : '14 min read' ?></span>
      <span class="meta-item">📍 Pai, Mae Hong Son</span>
    </div>
  </div>
</div>

<div class="container">
  <div class="guide-layout">

    <article class="guide-content">

      <p>Most Pai relocation content is written by tourists who stayed for two weeks. This guide is written by people who moved here and built lives — who know what the rainy season actually feels like, which areas flood, where the best land is, and what you wish you'd known before the first trip up Highway 1095.</p>

      <p>Pai is not for everyone. It's small, it's remote, and it will occasionally frustrate you. But if the fit is right — and for a specific type of person it absolutely is — there is nowhere in Southeast Asia quite like it.</p>

      <h2 id="is-pai-for-you">Is Pai the Right Move?</h2>

      <p>Pai attracts people who are done with cities — not temporarily burned out, but done. The common thread among long-term residents is a preference for space, nature, and time over convenience, density, and career proximity. The lifestyle is genuinely slow, in the best sense.</p>

      <p>You'll thrive in Pai if you value:</p>
      <ul>
        <li>Living surrounded by mountains, jungle, and rice fields</li>
        <li>A small, genuine community (a few hundred long-term expats) over an anonymous city</li>
        <li>Very low cost of living — especially once you own or lease land</li>
        <li>Thailand's best climate: genuinely cool November–February, warm dry March–May, intensely green June–October</li>
        <li>Creative, unconventional, slow-living culture — musicians, farmers, builders, writers</li>
        <li>Being 3 hours from a major city (Chiang Mai) with all its amenities</li>
      </ul>

      <p>Pai is not the right fit if you need:</p>
      <ul>
        <li>A large international school for children</li>
        <li>Regular hospital access beyond primary care</li>
        <li>A dense professional network or in-person business culture</li>
        <li>Urban nightlife, fine dining, or retail variety</li>
        <li>Fast flights to Bangkok (the drive to CNX takes 3 hours)</li>
      </ul>

      <div class="callout">
        <div class="callout-title">The honest version</div>
        <p>Come for a month before you commit to moving. Rent a bungalow, cook some meals, survive one bout of bad weather, feel what the town is like on a Tuesday in low season. Pai in November (peak season) and Pai in September (rainy season) are completely different experiences. Know which one you're signing up for.</p>
      </div>

      <h2 id="getting-here">Getting to Pai</h2>

      <h3>From Chiang Mai (the main route)</h3>
      <p>The standard route is Highway 1095 from Chiang Mai — 135 km of mountain road through jungle, with 762 curves. It's one of the most scenic drives in Thailand and takes 2.5–3.5 hours at a comfortable pace.</p>

      <ul>
        <li><strong>Minivan</strong> (most popular): departs from Chiang Mai Arcade Bus Terminal and Pratu Chiang Puak. ฿150–200 one-way, 3–3.5 hours. Book same-day or day before.</li>
        <li><strong>Government bus</strong>: ฿120–150, 4–4.5 hours, less frequent but cheap and reliable.</li>
        <li><strong>Drive your own car or motorbike</strong>: full freedom, but respect the road — especially in rain and at night. Many curves have no barriers and steep drops. First-timers should drive it in daylight.</li>
        <li><strong>Hire a driver</strong>: ฿1,500–2,500 from Chiang Mai. Easy to arrange via your guesthouse or a local agency.</li>
      </ul>

      <h3>From Bangkok</h3>
      <p>Fly Bangkok (BKK/DMK) → Chiang Mai (CNX). Flights take 1 hour, cost ฿800–2,500 depending on timing. Then connect to Pai by minivan. Total door-to-door from Bangkok: 5–6 hours. There is no direct connection from Bangkok to Pai by bus or train — always via Chiang Mai.</p>

      <h3>Pai Airport</h3>
      <p>PYY (Pai Airport) exists but has very irregular small-aircraft service — weather-dependent, infrequent, and often cancelled. Do not rely on it for regular travel.</p>

      <h2 id="areas">Best Areas to Live</h2>

      <div class="area-grid">
        <div class="area-card">
          <span class="area-tag">Walkable · Social</span>
          <h4>Pai Town Centre</h4>
          <p>Everything within walking distance. Best for newcomers getting their bearings. Noisier, denser, more tourist traffic November–February. Walking Street and the morning market are your backyard.</p>
        </div>
        <div class="area-card">
          <span class="area-tag">Expat favourite · Quiet</span>
          <h4>Ban Santichon Area</h4>
          <p>4km west of town toward the Chinese village. Higher elevation — noticeably cooler. Established long-term expat community. Good mix of Thai and Western neighbours. 10-min motorbike to town.</p>
        </div>
        <div class="area-card">
          <span class="area-tag">Rural · Land options</span>
          <h4>Mae Yen Valley</h4>
          <p>East of town past the bamboo bridge. Wide valley, rice fields, mountain backdrop. Popular for land plots. 10–15 min to town. Check flood elevation carefully — the valley floor can flood in rainy season.</p>
        </div>
        <div class="area-card">
          <span class="area-tag">Quiet · Affordable</span>
          <h4>Wang Nam Khiao</h4>
          <p>South of town, flatter terrain, more farmland character. Less scenery than the valley but very peaceful and good value. 15–20 min to town. Mostly Thai residential.</p>
        </div>
        <div class="area-card">
          <span class="area-tag">Very quiet · Thai village</span>
          <h4>Mae Hi (North)</h4>
          <p>Toward the hot springs, genuine Thai village feel. Almost no expat presence — for those who want total immersion. 15 min north of town on quiet roads.</p>
        </div>
        <div class="area-card">
          <span class="area-tag">Land · Off-grid</span>
          <h4>Hill plots (various)</h4>
          <p>Many long-term residents find elevated land outside any of the above valleys. Views are spectacular; road access varies. Test mobile signal and visit in rainy season before committing.</p>
        </div>
      </div>

      <div class="callout">
        <div class="callout-title">On flood elevation</div>
        <p>Parts of Pai Town and the Mae Yen Valley floor are in a flood plain. In unusually heavy rainy seasons (roughly every 5–7 years), some areas take on water. Before buying or leasing land, check the elevation relative to the Pai River and ask neighbours about past flooding. Land on slopes above the valley floor is never affected. We flag this on all our property listings. <a href="<?= lang_url('/land') ?>">Browse listings →</a></p>
      </div>

      <h2 id="visas">Visas — The Honest Picture</h2>

      <p>This is where most online guides are vague. Here's what actually works for long-term life in Pai in 2026:</p>

      <h3>Tourist visa / visa runs — increasingly difficult</h3>
      <p>The days of indefinite tourist visa runs are effectively over. Thai immigration has tightened — particularly Chiang Mai Immigration, which is one of the stricter offices. You can do tourist visa runs but it is not a sustainable long-term strategy. If you are planning to live in Pai, plan for a proper long-term visa.</p>

      <h3>Non-Immigrant O-A (Retirement)</h3>
      <p>The classic long-stay route for 50+. Requirements: ฿800,000 in a Thai bank account OR ฿65,000/month income certificate from your embassy, plus health insurance with minimum ฿40,000 outpatient / ฿400,000 inpatient coverage. Apply at a Thai consulate outside Thailand. Renewable annually at Chiang Mai Immigration.</p>

      <h3>LTR Visa — the new best option for remote workers</h3>
      <p>Thailand's Long-Term Resident visa (launched 2022, expanded 2024) is excellent for remote workers, retirees, and investors. Four categories — the "Work From Thailand" category requires provable foreign-sourced income above $80,000/year for the past 2 years. 10-year renewable, 90-day reporting waived (annual reporting only), work permit included. Apply via BOI (Board of Investment) website.</p>

      <h3>Non-Immigrant B (Business)</h3>
      <p>If you set up a legitimate Thai company and are on the payroll, you qualify for a Non-B + work permit. Minimum registered capital requirements apply. A local business lawyer in Chiang Mai can set this up for ฿25,000–60,000. Many expats running small businesses in Pai go this route.</p>

      <h3>Marriage / Non-Immigrant O (Thai spouse)</h3>
      <p>If married to a Thai citizen, the Non-O visa is straightforward — renewable annually at Chiang Mai Immigration with proof of marriage and ฿400,000 in a Thai bank account.</p>

      <h2 id="timeline">Moving Timeline</h2>

      <div class="timeline">
        <div class="timeline-item">
          <div class="timeline-num">1</div>
          <div class="timeline-body">
            <h4>Trial month (before committing)</h4>
            <p>Rent a bungalow for 4 weeks. Try both high season and one wet-season weekend if possible. Test your internet needs from a rural location. Explore all the areas listed above on a motorbike.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-num">2</div>
          <div class="timeline-body">
            <h4>Sort your visa</h4>
            <p>Begin the appropriate visa process for your situation before moving — don't arrive on a tourist visa expecting to sort it in-country. LTR and Non-OA applications can begin from your home country.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-num">3</div>
          <div class="timeline-body">
            <h4>Secure accommodation</h4>
            <p>Sign a 6–12 month rental (not monthly — you'll get a better rate and avoid losing the place). Facebook groups "Pai Rentals" and "Pai Thailand Community" are the best sources. Avoid committing to long-term rent until after your trial month.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-num">4</div>
          <div class="timeline-body">
            <h4>Get a motorbike</h4>
            <p>Rent first (฿2,500–4,500/month), then buy secondhand once you know the roads and what you need. Register at the Pai Land Transport Office — critical for insurance and legal riding.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-num">5</div>
          <div class="timeline-body">
            <h4>Bank account</h4>
            <p>Bangkok Bank and Kasikorn (KBank) are the most expat-friendly. Bring your passport and Non-Immigrant visa — tourist visas make account opening harder. The Pai branches are small; the Chiang Mai branches are easier for initial setup.</p>
          </div>
        </div>
        <div class="timeline-item">
          <div class="timeline-num">6</div>
          <div class="timeline-body">
            <h4>Consider land (6–18 months in)</h4>
            <p>Once you're certain Pai is home, the economics of leasing land and building make strong sense over the medium term. A year of renting gives you time to find the right plot, understand the areas properly, and build without rushing.</p>
          </div>
        </div>
      </div>

      <h2 id="what-surprises">What Surprises People</h2>

      <h3>The rainy season is not what you expect</h3>
      <p>June–October brings heavy daily rain — often intense downpours that clear within an hour, leaving everything brilliantly green. It's not miserable; it's lush and cooler. The valley transforms. But dirt roads become mud, motorbike rides require rain gear, and a few roads become temporarily impassable after extreme events. Locals love this season. Most tourists avoid it — which means prices drop and Pai is yours.</p>

      <h3>The community is smaller and tighter than you'd expect</h3>
      <p>After a few months, you know everyone. This is a feature, not a bug, for the right person — genuine community builds fast. For those who valued urban anonymity, it takes adjustment. News travels. Everyone knows your business eventually.</p>

      <h3>Chiang Mai is your second home whether you like it or not</h3>
      <p>Immigration appointments, hospital visits, specific shopping, visa renewals, airport runs — plan on Chiang Mai once or twice a month in the first year. This either feels like a pleasant city trip or an annoying obligation depending on your mindset. Most residents come to enjoy it.</p>

      <h3>Building or renovating takes longer than quoted</h3>
      <p>Skilled labour in Pai is limited. Projects run long. If you're building on land, add 30–50% to your timeline estimate and have a plan for where you live while it happens. Rainy season halts outdoor construction. This is normal — not a crisis.</p>

      <h3>The road earns respect fast</h3>
      <p>Highway 1095 is manageable at a sensible pace and becomes second nature within weeks. It is unforgiving to distraction, speed, and riding impaired. Locals drive it slowly and carefully. Tourists who race it cause most of the accidents. Respect the curves; they'll become your commute.</p>

      <h2 id="long-term">Going Long-Term: The Land Question</h2>

      <p>Almost every long-term Pai resident eventually asks the same question: should I lease land and build? The answer, for those who are certain they're staying, is almost always yes.</p>

      <p>The economics work clearly in your favour after 4–6 years compared to renting. But the real reason people build in Pai isn't financial — it's that having your own land, with your own design, surrounded by nature you chose, is fundamentally different from renting someone else's space. You plant trees that you'll watch grow. You build a solar system and cut off the grid. You design a kitchen for the way you actually cook.</p>

      <p>We specialise in exactly this — finding the right land in Pai for people who've decided to stay. We know the areas, the title deeds, the local builders, and the gotchas that guidebooks don't mention.</p>

      <a href="<?= lang_url('/land') ?>" class="btn btn-outline" style="display:inline-block;margin-top:8px">Browse available land →</a>

      <div style="margin-top:12px">
        <a href="<?= lang_url('/guide/buying-land-thailand') ?>" style="font-size:0.875rem">Read: How to buy land in Thailand as a foreigner →</a>
      </div>

      <h2 id="checklist">Moving to Pai — Checklist</h2>

      <div class="checklist">
        <h4>Before you arrive</h4>
        <ul>
          <li>Confirm visa category and begin application</li>
          <li>Get international health insurance quotes — compare 3+ providers</li>
          <li>Unlock your phone for Thai SIMs</li>
          <li>Book first month accommodation (not a hotel — a bungalow with kitchen)</li>
          <li>Ship or store anything you can't carry — the mountain road limits what arrives by car</li>
        </ul>
      </div>

      <div class="checklist" style="margin-top:16px">
        <h4>First two weeks</h4>
        <ul>
          <li>Buy a local SIM (TRUE Move H recommended for Pai area coverage)</li>
          <li>Rent a motorbike — test it on the 1095 before committing</li>
          <li>Register your address with local immigration (TM30 form — your landlord should assist)</li>
          <li>Open a Thai bank account (Chiang Mai branch, Non-Immigrant visa required)</li>
          <li>Explore every area by motorbike before deciding where to live long-term</li>
          <li>Find the morning market, the best local restaurant for khao soi, and the nearest clinic</li>
        </ul>
      </div>

      <div class="checklist" style="margin-top:16px">
        <h4>First three months</h4>
        <ul>
          <li>Sign your longer-term rental (6–12 months) and negotiate properly</li>
          <li>Buy a secondhand motorbike once you know what you need</li>
          <li>Find your 90-day reporting process (online, Chiang Mai office, or postal)</li>
          <li>Make one Chiang Mai hospital connection — know your hospital and doctor</li>
          <li>If you're working remotely: test every broadband/4G option at your actual property</li>
        </ul>
      </div>

      <!-- FAQ -->
      <div class="faq-block">
        <p class="eyebrow" style="margin-bottom:12px">Common Questions</p>
        <h2 style="margin-top:0;padding-top:0;border-top:none">Moving to Pai FAQ</h2>
        <?php foreach ($faqs as $faq): ?>
        <div class="faq-item">
          <div class="faq-q"><?= htmlspecialchars($faq['q']) ?></div>
          <div class="faq-answer"><?= htmlspecialchars($faq['a']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Related guides -->
      <div class="related-grid">
        <p class="eyebrow" style="margin-bottom:0">Keep reading</p>
        <a href="<?= lang_url('/guide/cost-of-living-pai-thailand') ?>" class="related-link">
          <span class="related-link-title">Cost of Living in Pai — Full 2026 Budget Guide</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/buying-land-thailand') ?>" class="related-link">
          <span class="related-link-title">Buying Land in Thailand as a Foreigner</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/thai-lease-agreements') ?>" class="related-link">
          <span class="related-link-title">Thai Lease Agreements — What You Need to Know</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/guide/jungle-home-construction') ?>" class="related-link">
          <span class="related-link-title">Building a Home in the Pai Jungle</span>
          <span class="related-link-arrow">→</span>
        </a>
        <a href="<?= lang_url('/land') ?>" class="related-link">
          <span class="related-link-title">Browse Land &amp; Properties Available Now</span>
          <span class="related-link-arrow">→</span>
        </a>
      </div>

    </article>

    <aside>
      <div class="guide-toc">
        <h4>Contents</h4>
        <ol>
          <li><a href="#is-pai-for-you">Is Pai for you?</a></li>
          <li><a href="#getting-here">Getting to Pai</a></li>
          <li><a href="#areas">Best areas to live</a></li>
          <li><a href="#visas">Visas explained</a></li>
          <li><a href="#timeline">Moving timeline</a></li>
          <li><a href="#what-surprises">What surprises people</a></li>
          <li><a href="#long-term">The land question</a></li>
          <li><a href="#checklist">Moving checklist</a></li>
        </ol>
      </div>
      <div class="guide-cta">
        <p>Have a question we didn't answer? We're here and happy to help — no obligation.</p>
        <a href="<?= wa_link('Hi, I\'m thinking about moving to Pai and have some questions.') ?>" class="btn btn-wa" target="_blank" rel="noopener" style="width:100%;justify-content:center">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
          Ask us on WhatsApp
        </a>
      </div>
    </aside>

  </div>
</div>

<?php cta_section('Ready to find your place in Pai?', 'Browse available land and properties, or just reach out — we know every corner of this valley.'); ?>
<?php footer(); ?>
<?php wa_sticky(); ?>
</body></html>
