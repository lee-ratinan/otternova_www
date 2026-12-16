<?php
/**
 * Contact page: a "find a quick answer" box over the help center, then the contact form; see App\Controllers\Home::contact()
 * @var string      $locale
 * @var list<array> $helpIndex     help pages to search, from App\Libraries\HelpRepository::searchIndex() with their url
 * @var list<array> $helpTopics    help sections: slug, title
 * @var list<array> $helpQuestions common questions: text, url
 */
use App\Controllers\Help;

$this->extend('_layout');
?>
<?= $this->section('content') ?>
    <div class="page-title dark-background" style="background-image: url(<?= assets_url('img/website/hero-img-' . $locale . '.webp') ?>);">
        <div class="container position-relative" data-aos="fade-left" data-aos-duration="800">
            <h1><?= lang('Meta.page-title.' . $slug) ?></h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="<?= base_url($locale . '/home') ?>"><?= lang('Meta.page-title.home') ?></a></li>
                    <li class="current"><?= lang('Meta.page-title.' . $slug) ?></li>
                </ol>
            </nav>
        </div>
    </div>
    <section id="contact" class="contact section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-6" data-aos="fade-up" data-aos-duration="1200">
                    <?php /* Find a quick answer: point the visitor to a help page before they write to us. Common questions
                       and topics are plain links; the script below adds searching and lists a topic's pages here. */ ?>
                    <div id="help-finder" class="contact-form-container help-finder mb-4"
                         data-none="<?= esc(lang('Contact.help.none'), 'attr') ?>"
                         data-new-tab="<?= esc(lang('Contact.help.new-tab'), 'attr') ?>"
                         data-expand="<?= esc(lang('Contact.help.expand'), 'attr') ?>"
                         data-collapse="<?= esc(lang('Contact.help.collapse'), 'attr') ?>">
                        <?php /* the toggle needs the script, so it starts hidden; "Still need help?" folds the card away */ ?>
                        <div class="help-finder-head">
                            <h2><?= lang('Contact.help.title') ?></h2>
                            <button type="button" class="help-finder-toggle" aria-expanded="true" aria-controls="help-finder-body" aria-label="<?= esc(lang('Contact.help.collapse'), 'attr') ?>" hidden>
                                <i class="bi bi-dash-lg" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div id="help-finder-body">
                        <p class="help-finder-intro"><?= lang('Contact.help.subtitle') ?></p>
                        <div role="search" class="help-finder-search" hidden>
                            <label for="help-q" class="form-label fw-semibold"><?= lang('Contact.help.label') ?></label>
                            <input type="search" id="help-q" class="form-control" placeholder="<?= esc(lang('Contact.help.placeholder'), 'attr') ?>" autocomplete="off" maxlength="200" aria-controls="help-results">
                        </div>
                        <div id="help-results" class="help-results" aria-live="polite"></div>
                        <?php if ($helpTopics !== []): ?>
                            <p class="small fw-semibold mt-3 mb-2" id="help-topics-label"><?= lang('Contact.help.topics') ?></p>
                            <div class="help-topics" role="group" aria-labelledby="help-topics-label">
                                <?php foreach ($helpTopics as $topic): ?>
                                    <a class="help-topic" href="<?= esc(Help::url($locale, $topic['slug']), 'attr') ?>" data-topic="<?= esc($topic['slug'], 'attr') ?>"><?= esc($topic['title']) ?></a>
                                <?php endforeach ?>
                            </div>
                        <?php endif ?>
                        <?php if ($helpQuestions !== []): ?>
                            <p class="small fw-semibold mt-3 mb-2"><?= lang('Contact.help.common') ?></p>
                            <ul class="help-questions list-unstyled mb-3">
                                <?php foreach ($helpQuestions as $question): ?>
                                    <li><i class="bi bi-question-circle me-2" aria-hidden="true"></i><a href="<?= esc($question['url'], 'attr') ?>"><?= esc($question['text']) ?></a></li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                        <p class="mb-0 small">
                            <a href="<?= esc(Help::url($locale), 'attr') ?>"><?= lang('Contact.help.all') ?></a>
                            &middot;
                            <a href="#contact-form" class="help-finder-still"><?= lang('Contact.help.still') ?></a>
                        </p>
                        </div>
                    </div>
                    <div class="contact-form-container mb-3" id="contact-form">
                        <h2><?= lang('Contact.form.title') ?></h2>
                        <p><?= lang('Contact.form.subtitle') ?></p>
                        <form action="<?= base_url('submit-contact-form') ?>" method="post" class="php-email-form">
                            <?php /* gaps between fields: 16px when stacked on mobile (mt-3), 24px between rows on desktop (pt-md-4) */ ?>
                            <div class="row">
                                <div class="col-md-6 form-group pt-md-4">
                                    <label for="name" class="visually-hidden"><?= lang('Contact.form.name') ?></label><input type="text" name="name" class="form-control" id="name" placeholder="<?= lang('Contact.form.name') ?>" autocomplete="name" maxlength="128" required>
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0 pt-md-4">
                                    <label for="email" class="visually-hidden"><?= lang('Contact.form.email') ?></label><input type="email" class="form-control" name="email" id="email" placeholder="<?= lang('Contact.form.email') ?>" autocomplete="email" maxlength="128" required>
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0 pt-md-4">
                                    <label for="phone" class="visually-hidden"><?= lang('Contact.form.phone') ?></label><input type="tel" class="form-control" name="phone" id="phone" placeholder="<?= lang('Contact.form.phone') ?>" autocomplete="tel" maxlength="32">
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0 pt-md-4">
                                    <label for="subject" class="visually-hidden"><?= lang('Contact.form.subject') ?></label>
                                    <select id="subject" name="subject" class="form-control" required>
                                        <option value="" disabled selected><?= lang('Contact.form.subject-options.select') ?></option>
                                        <option value="general"><?= lang('Contact.form.subject-options.general') ?></option>
                                        <option value="technical"><?= lang('Contact.form.subject-options.technical') ?></option>
                                        <option value="sales"><?= lang('Contact.form.subject-options.sales') ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group mt-3 mt-md-0 pt-md-4">
                                <label for="message" class="visually-hidden"><?= lang('Contact.form.message') ?></label>
                                <textarea class="form-control" name="message" id="message" rows="5" placeholder="<?= lang('Contact.form.message') ?>" required></textarea>
                            </div>
                            <div id="message-suggest" class="help-results help-results-message mt-3" aria-live="polite" hidden>
                                <p class="small fw-semibold mb-2"><?= lang('Contact.help.before-you-send') ?></p>
                                <ul class="list-unstyled mb-0"></ul>
                            </div>
                            <input type="hidden" name="locale" value="<?= $locale ?>">
                            <input type="hidden" name="form_token" value="<?= esc($formToken) ?>">
                            <?php /* honeypot: hidden from people, so only a bot fills it in */ ?>
                            <div aria-hidden="true" style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden">
                                <label for="website">Website</label>
                                <input type="text" name="website" id="website" value="" tabindex="-1" autocomplete="off">
                            </div>
                            <div class="my-3" aria-live="polite">
                                <div class="loading"><?= lang('Contact.form.loading') ?></div>
                                <div class="error-message"></div>
                                <div class="sent-message"><?= lang('Contact.form.complete') ?></div>
                            </div>
                            <div class="form-submit">
                                <button class="w-100" type="submit"><?= lang('Contact.form.send') ?></button>
                            </div>
                            <p class="text-center mt-3"><?= lang('Contact.form.disclaimer') ?></p>
                        </form>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="contact-cards-container">
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="600">
                            <div class="icon-box">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                            </div>
                            <div class="contact-text">
                                <h3><?= lang('Contact.info.email') ?></h3>
                                <p><a href="mailto:<?= esc(getenv('OTTER_EMAIL'), 'attr') ?>"><?= esc(getenv('OTTER_EMAIL')) ?></a></p>
                            </div>
                        </div>
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="800">
                            <div class="icon-box">
                                <i class="bi bi-clock" aria-hidden="true"></i>
                            </div>
                            <div class="contact-text">
                                <h3><?= lang('Contact.info.open') ?></h3>
                                <p><?= lang('Contact.info.open-detail') ?></p>
                            </div>
                        </div>
                        <?php
                        $social = listOtterSocialMedia();
                        $socialString = '';
                        foreach ($social as $key => $value) {
                            if (!empty($value)) {
                                $socialString .= '<a href="' . esc($value, 'attr') . '" class="' . $key . '"><i class="bi bi-' . $key . ' me-3" aria-hidden="true"></i> ' . lang('Contact.social-media.' . $key) . '</a><br/>';
                            }
                        }
                        ?>
                        <div class="contact-card w-100 <?= (empty($socialString) ? 'd-none' : '') ?>" data-aos="fade-left" data-aos-duration="1000">
                            <div class="icon-box">
                                <i class="bi bi-share" aria-hidden="true"></i>
                            </div>
                            <div class="contact-text">
                                <h3><?= lang('Contact.info.social-media') ?></h3>
                                <?= $socialString ?>
                            </div>
                        </div>
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="1200">
                            <div class="display-6"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
                            <p>
                                <b><?= lang('Contact.text.shield-1') ?></b><br/>
                                <?= lang('Contact.text.shield-2') ?>
                            </p>
                        </div>
                        <div class="contact-card w-100" data-aos="fade-left" data-aos-duration="1400">
                            <div class="display-6"><i class="bi bi-clock-history" aria-hidden="true"></i></div>
                            <p>
                                <b><?= lang('Contact.text.clock-1') ?></b><br/>
                                <?= lang('Contact.text.clock-2') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="<?= assets_url('vendor/php-email-form/validate.js') ?>"></script>
    <style>
        .help-finder .help-topics { display: flex; flex-wrap: wrap; gap: .5rem; }
        .help-finder .help-topic { display: inline-block; padding: .3rem .8rem; border: 1px solid color-mix(in srgb, var(--default-color, #333), transparent 75%); border-radius: 50rem; font-size: .875rem; color: var(--default-color, #333); text-decoration: none; }
        .help-finder .help-topic:hover, .help-finder .help-topic:focus-visible, .help-finder .help-topic[aria-pressed="true"] { border-color: var(--accent-color, #0d6efd); color: var(--accent-color, #0d6efd); }
        .help-finder .help-questions li { margin-bottom: .35rem; }
        .help-finder .help-finder-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; }
        .help-finder.is-collapsed .help-finder-head h2 { margin-bottom: 0; }
        .help-finder .help-finder-intro { font-size: 15px; line-height: 1.6; margin-bottom: 25px; }
        .help-finder .help-finder-toggle { flex: none; width: 2.25rem; height: 2.25rem; display: inline-flex; align-items: center; justify-content: center; padding: 0; border: 1px solid color-mix(in srgb, var(--default-color, #333), transparent 75%); border-radius: 50%; background: none; color: var(--default-color, #333); font-size: 1.1rem; }
        .help-finder .help-finder-toggle:hover, .help-finder .help-finder-toggle:focus-visible { border-color: var(--accent-color, #0d6efd); color: var(--accent-color, #0d6efd); }
        #contact-form { scroll-margin-top: 100px; }
        .help-results ul { margin: 0; }
        .help-results li { padding: .6rem 0; border-bottom: 1px solid color-mix(in srgb, var(--default-color, #333), transparent 88%); }
        .help-results li:last-child { border-bottom: 0; }
        .help-results .help-result-meta { display: block; font-size: .8rem; opacity: .7; }
        .help-results .help-result-desc { display: block; font-size: .875rem; opacity: .85; }
        #help-results:not(:empty) { margin-top: 1rem; }
        .help-results-message { padding: .75rem 1rem; border-radius: .5rem; background: color-mix(in srgb, var(--accent-color, #0d6efd), transparent 92%); }
    </style>
    <script type="application/json" id="help-index"><?= json_encode(array_map(static fn (array $e) => [
        's' => $e['section'], 'p' => $e['page'], 'u' => $e['url'], 't' => $e['title'], 'd' => $e['description'],
        'st' => $e['sectionTitle'], 'k' => $e['keywords'], 'h' => $e['headings'],
    ], $helpIndex), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <script <?= csp_script_nonce() ?>>
        // Find a quick answer: rank the help pages against what the visitor types, with no AI and no server call.
        // Each page is matched on its title, keywords (front matter), description, headings and section, weighted in
        // that order. Words are split with Intl.Segmenter, so Thai, Japanese and Chinese work without spaces; those
        // scripts and Korean are also matched on two-letter pieces. English words are reduced to a rough stem
        // (bookings → book), and a longer word may have a typo or two.
        (() => {
            const finder = document.getElementById('help-finder');
            const indexEl = document.getElementById('help-index');
            if (!finder || !indexEl) return;
            const pages = JSON.parse(indexEl.textContent);
            if (pages.length === 0) return;

            const locale = document.documentElement.lang || 'en';
            const segmenter = typeof Intl !== 'undefined' && Intl.Segmenter ? new Intl.Segmenter(locale, {granularity: 'word'}) : null;
            const PIECES = /[฀-໿က-႟ក-៿぀-ヿ㐀-鿿가-힯豈-﫿]/;
            const LATIN = /^[a-z0-9]+$/;
            const STOP = new Set(('a an and are am be been can cant could do does dont didnt doesnt for from get got have has how i if ' +
                'im in into is isnt it its me my not of on or our please the there this to us want wanted we what when where which who ' +
                'why will with wont would you your help need t s ' +
                // the same little words in the other site languages, so they don't count against a page
                'ยังไง อย่างไร ได้ ไหม ไม่ ฉัน เรา ของ การ ที่ จะ ให้ หน่อย ครับ ค่ะ คะ จ้า ทำ อยาก ต้อง ว่า มี ใน ' +
                'の は が を に で と も へ です ます か どう どうやって 方法 したい ' +
                '的 吗 嗎 怎么 怎麼 如何 我 我们 我們 了 在 是 要 想 ' +
                '어떻게 방법 하나요 나요 저는 제가 ' +
                'saya bagaimana cara yang dan untuk di ke tidak boleh ingin mahu').split(' '));
            // Verbs that say little about the topic: they count less, and not at all on a page without them ("change logo")
            const WEAK = new Set(['add', 'chang', 'set', 'setup', 'make', 'use', 'us', 'find', 'see', 'show', 'edit', 'updat', 'creat', 'know', 'work', 'do', 'go', 'way', 'arriv', 'receiv', 'com', 'wrong', 'problem', 'issu', 'error', 'broken',
                'เปิด', 'เปลี่ยน', 'เพิ่ม', 'แก้ไข', 'ใหม่', 'ใช้', 'ดู', 'หา']);
            const FIELDS = [['t', 10], ['k', 8], ['d', 3], ['h', 3], ['st', 2]];

            const normalize = (text) => text.normalize('NFD').replace(/[̀-ͯ]/g, '').normalize('NFKC')
                .toLowerCase().replace(/['’]/g, '');

            const stem = (word) => {
                if (!LATIN.test(word) || word.length < 4) return word;
                if (word.endsWith('ies') && word.length > 4) word = word.slice(0, -3) + 'y';
                else if (/(ss|sh|ch|x)es$/.test(word)) word = word.slice(0, -2);
                else if (word.endsWith('s') && !word.endsWith('ss')) word = word.slice(0, -1);
                if (word.endsWith('ing') && word.length > 5) word = word.slice(0, -3);
                else if (word.endsWith('ed') && word.length > 4) word = word.slice(0, -2);
                if (/([b-df-hj-np-tv-z])\1$/.test(word) && !/(ff|ll|ss|zz)$/.test(word)) word = word.slice(0, -1);
                if (word.endsWith('e') && word.length > 4) word = word.slice(0, -1);
                return word;
            };

            // {words, pieces}: the words of a text, and the two-letter pieces of its words in scripts without spaces
            const tokenize = (text) => {
                const norm = normalize(text);
                const raw = segmenter
                    ? Array.from(segmenter.segment(norm)).filter((s) => s.isWordLike).map((s) => s.segment)
                    : norm.split(/[^\p{L}\p{N}]+/u);
                const words = new Set();
                const pieces = new Set();
                for (const word of raw) {
                    if (word === '' || STOP.has(word)) continue;
                    if (PIECES.test(word)) {
                        words.add(word);
                        const chars = Array.from(word);
                        for (let i = 0; i < chars.length - 1; i++) pieces.add(chars[i] + chars[i + 1]);
                        if (chars.length === 1) pieces.add(word);
                    } else if (word.length > 1 || /\d/.test(word)) {
                        words.add(stem(word));
                    }
                }
                return {words: [...words], pieces: [...pieces]};
            };

            const distance = (a, b, max) => {
                if (Math.abs(a.length - b.length) > max) return max + 1;
                let prev = Array.from({length: b.length + 1}, (_, i) => i);
                for (let i = 1; i <= a.length; i++) {
                    const row = [i];
                    let best = i;
                    for (let j = 1; j <= b.length; j++) {
                        row[j] = Math.min(prev[j] + 1, row[j - 1] + 1, prev[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
                        best = Math.min(best, row[j]);
                    }
                    if (best > max) return max + 1;
                    prev = row;
                }
                return prev[b.length];
            };

            // How well one query word matches a set of page words: 1 exact, .6 one starts the other, .5 a typo away
            const quality = (q, set, list) => {
                if (set.has(q)) return 1;
                let best = 0;
                const typos = LATIN.test(q) && q.length >= 5 ? (q.length >= 8 ? 2 : 1) : 0;
                for (const w of list) {
                    if ((q.length >= 3 && w.startsWith(q)) || (w.length >= 4 && q.startsWith(w)) ||
                        (PIECES.test(q) && q.length >= 2 && (w.startsWith(q) || (w.length >= 2 && q.startsWith(w))))) {
                        best = Math.max(best, .6);
                    } else if (typos && best < .5 && distance(q, w, typos) <= typos) {
                        best = .5;
                    }
                }
                return best;
            };

            const prepared = pages.map((page) => {
                const fields = FIELDS.map(([key, weight]) => {
                    const text = Array.isArray(page[key]) ? page[key].join(' , ') : page[key];
                    const {words, pieces} = tokenize(text || '');
                    return {weight, words: new Set(words), wordList: words, pieces: new Set(pieces), pieceList: pieces};
                });
                const phrases = [page.t, ...page.k].map(normalize);
                return {page, fields, phrases};
            });

            const rank = (query, limit) => {
                const {words, pieces} = tokenize(query);
                if (words.length === 0 && pieces.length === 0) return [];
                const phrase = normalize(query).trim();
                const score = (entry, terms, kind) => {
                    if (terms.length === 0) return 0;
                    let total = 0, matched = 0, all = 0;
                    for (const q of terms) {
                        const weight = WEAK.has(q) ? .3 : 1;
                        let best = 0;
                        for (const f of entry.fields) {
                            best = Math.max(best, f.weight * quality(q, kind === 'w' ? f.words : f.pieces, kind === 'w' ? f.wordList : f.pieceList));
                        }
                        if (best > 0) { total += best * weight; matched += weight; }
                        if (best > 0 || weight === 1) all += weight;
                    }
                    if (all === 0) return 0;
                    const coverage = matched / all;
                    return total * coverage * coverage;
                };
                return prepared.map((entry) => {
                    // two-letter pieces stand in for words only where the browser cannot split words; otherwise they just break ties
                    const w = score(entry, words, 'w'), p = score(entry, pieces, 'p');
                    let s = segmenter ? w + .15 * p : Math.max(w, .8 * p);
                    if (phrase.length >= 4 && entry.phrases.some((p) => p === phrase || (phrase.length >= 6 && p.includes(phrase)))) s += 10;
                    if (entry.page.p === null) s *= .7;
                    return {page: entry.page, s};
                }).filter((r) => r.s >= 4).sort((a, b) => b.s - a.s).slice(0, limit).map((r) => r.page);
            };

            const item = (page, newTab) => {
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = page.u;
                a.className = 'fw-semibold';
                a.textContent = page.t;
                if (newTab) {
                    a.target = '_blank';
                    a.rel = 'noopener';
                    const hint = document.createElement('span');
                    hint.className = 'visually-hidden';
                    hint.textContent = ' (' + finder.dataset.newTab + ')';
                    a.append(hint);
                }
                const meta = document.createElement('span');
                meta.className = 'help-result-meta';
                meta.textContent = page.p === null ? '' : page.st;
                li.append(a);
                if (meta.textContent !== '') li.append(meta);
                if (page.d) {
                    const d = document.createElement('span');
                    d.className = 'help-result-desc';
                    d.textContent = page.d;
                    li.append(d);
                }
                return li;
            };

            const debounce = (fn, ms) => {
                let timer;
                return (...args) => { clearTimeout(timer); timer = setTimeout(() => fn(...args), ms); };
            };

            // Fold the card away (heading and [+] stay) to bring the form up; [+] opens it again
            const body = document.getElementById('help-finder-body');
            const toggle = finder.querySelector('.help-finder-toggle');
            const setOpen = (open) => {
                body.hidden = !open;
                finder.classList.toggle('is-collapsed', !open);
                toggle.setAttribute('aria-expanded', String(open));
                toggle.setAttribute('aria-label', open ? finder.dataset.collapse : finder.dataset.expand);
                toggle.querySelector('i').className = open ? 'bi bi-dash-lg' : 'bi bi-plus-lg';
            };
            toggle.hidden = false;
            toggle.addEventListener('click', () => {
                const open = body.hidden;
                setOpen(open);
                if (open) document.getElementById('help-q').focus();
            });
            finder.querySelector('.help-finder-still').addEventListener('click', (event) => {
                event.preventDefault();
                setOpen(false);
                const form = document.getElementById('contact-form');
                form.scrollIntoView({behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'});
                document.getElementById('name')?.focus({preventScroll: true});
            });

            // The search box and the topics
            const search = finder.querySelector('.help-finder-search');
            const input = document.getElementById('help-q');
            const results = document.getElementById('help-results');
            const topics = [...finder.querySelectorAll('.help-topic')];
            search.hidden = false;

            const show = (list) => {
                results.replaceChildren();
                if (list === null) return;
                if (list.length === 0) {
                    const p = document.createElement('p');
                    p.className = 'small mb-0';
                    p.textContent = finder.dataset.none;
                    results.append(p);
                    return;
                }
                const ul = document.createElement('ul');
                ul.className = 'list-unstyled';
                list.forEach((page) => ul.append(item(page, false)));
                results.append(ul);
            };

            input.addEventListener('input', debounce(() => {
                topics.forEach((t) => t.removeAttribute('aria-pressed'));
                show(input.value.trim() === '' ? null : rank(input.value, 5));
            }, 150));

            topics.forEach((topic) => {
                topic.setAttribute('role', 'button');
                topic.addEventListener('click', (event) => {
                    event.preventDefault();
                    const pressed = topic.getAttribute('aria-pressed') === 'true';
                    topics.forEach((t) => t.removeAttribute('aria-pressed'));
                    input.value = '';
                    if (pressed) { show(null); return; }
                    topic.setAttribute('aria-pressed', 'true');
                    const inTopic = pages.filter((p) => p.s === topic.dataset.topic);
                    show([...inTopic.filter((p) => p.p !== null), ...inTopic.filter((p) => p.p === null)]);
                });
            });

            // While the visitor writes their message: the pages that may answer it, opened in a new tab so the
            // message they are writing stays
            const message = document.getElementById('message');
            const suggest = document.getElementById('message-suggest');
            if (message && suggest) {
                const list = suggest.querySelector('ul');
                message.addEventListener('input', debounce(() => {
                    const found = message.value.trim().length >= 12 ? rank(message.value, 3) : [];
                    list.replaceChildren(...found.map((page) => item(page, true)));
                    suggest.hidden = found.length === 0;
                }, 400));
            }
        })();
    </script>
<?php $this->endSection() ?>