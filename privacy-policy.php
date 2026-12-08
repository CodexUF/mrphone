<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$currentPage = 'privacy';
$pageTitle = 'Privacy policy';
$pageDescription = 'How MrPhone collects, uses and protects the personal information you share through this website, in store and by phone.';

require __DIR__ . '/includes/header.php';

$heroEyebrow = 'Legal';
$heroTitle = 'Privacy policy';
$heroAccent = 'Plain English, no small print.';
$heroText = 'This policy explains what we collect when you use mrphone.co.uk, why we need it, and the rights you have over your information.';
$heroCta = 'Contact us';
require __DIR__ . '/includes/page-hero.php';
?>

<section class="py-16 sm:py-20">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="grid gap-12 lg:grid-cols-12">
            <aside class="lg:col-span-4">
                <div class="sticky top-28 rounded-2xl border border-line/80 bg-white/[0.015] p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-muted">Last updated</p>
                    <p class="mt-2 text-sm font-semibold">December 2026</p>

                    <p class="mt-6 text-[10px] font-bold uppercase tracking-[0.18em] text-muted">Jump to</p>
                    <nav class="mt-3 space-y-2 text-sm text-muted" aria-label="Policy sections">
                        <?php
                        $toc = [
                            'who-we-are' => 'Who we are',
                            'what-we-collect' => 'What we collect',
                            'why' => 'Why we use it',
                            'cookies' => 'Cookies',
                            'sharing' => 'Who we share it with',
                            'retention' => 'How long we keep it',
                            'rights' => 'Your rights',
                            'security' => 'Security',
                            'contact' => 'Contact and complaints',
                        ];
                        foreach ($toc as $id => $label): ?>
                            <a href="#<?= e($id) ?>" class="block transition hover:text-lime"><?= e($label) ?></a>
                        <?php endforeach; ?>
                    </nav>

                    <div class="mt-6 border-t border-line/70 pt-5 text-xs text-muted">
                        <p class="font-semibold text-cream">Questions?</p>
                        <a href="mailto:<?= e($stores[0]['email']) ?>" class="mt-1 block hover:text-lime"><?= e($stores[0]['email']) ?></a>
                    </div>
                </div>
            </aside>

            <div class="prose-policy lg:col-span-8">
                <section id="who-we-are">
                    <h2>Who we are</h2>
                    <p>
                        MrPhone ("we", "us", "our") is an independent tech repair and retail business with nine stores
                        across London, Berkshire, Oxfordshire, Hertfordshire and West Sussex. Our main shop and
                        correspondence address is <strong><?= e($stores[0]['address']) ?></strong>.
                    </p>
                    <p>
                        For the purposes of UK data protection law, MrPhone is the data controller for the personal
                        information described in this policy. You can reach us at
                        <a href="mailto:<?= e($stores[0]['email']) ?>"><?= e($stores[0]['email']) ?></a> or on
                        <a href="<?= e(tel_href($stores[0]['phone'])) ?>"><?= e($stores[0]['phone']) ?></a>.
                    </p>
                </section>

                <section id="what-we-collect">
                    <h2>What we collect</h2>
                    <p>We only ask for what we need to answer your enquiry or complete a repair:</p>
                    <ul>
                        <li><strong>Enquiry details</strong> — your name, phone number, email address, preferred store, device and a description of the problem.</li>
                        <li><strong>Wholesale details</strong> — your business name, city, product interests, quantity, condition, brands and expected budget.</li>
                        <li><strong>Repair records</strong> — device details, work carried out, parts used and warranty dates, kept so we can honour guarantees.</li>
                        <li><strong>Technical information</strong> — standard server logs such as IP address and browser type, generated when any website is visited.</li>
                    </ul>
                    <p>
                        We do not collect payment card details through this website. Please do not send sensitive
                        information such as passwords or bank details in a message.
                    </p>
                </section>

                <section id="why">
                    <h2>Why we use it</h2>
                    <ul>
                        <li><strong>To reply to you</strong> and arrange a repair, purchase or wholesale quote (our legitimate interests, and steps taken at your request before entering a contract).</li>
                        <li><strong>To carry out and warrant repairs</strong> and maintain accurate service records (performance of a contract).</li>
                        <li><strong>To keep the site secure</strong>, prevent spam and abuse, and diagnose technical problems (legitimate interests).</li>
                        <li><strong>To meet legal obligations</strong> such as accounting, tax and consumer law requirements.</li>
                        <li><strong>To send marketing</strong> only where you have specifically opted in. We do not add enquiry form submissions to a mailing list.</li>
                    </ul>
                </section>

                <section id="cookies">
                    <h2>Cookies and local storage</h2>
                    <p>
                        This site keeps things deliberately simple. We use a single session cookie to protect forms
                        against cross-site request forgery and to remember a submission result. It contains no
                        advertising identifiers and is removed when your session ends.
                    </p>
                    <p>
                        Pages embed Google Fonts and Google Maps, and the design system is loaded from a CDN. Those
                        providers may receive your IP address and set their own cookies when their content loads.
                        We do not run advertising or cross-site tracking pixels.
                    </p>
                    <p>
                        You can block or delete cookies in your browser settings. Core browsing and enquiry forms will
                        still work, though the security token may need to be refreshed.
                    </p>
                </section>

                <section id="sharing">
                    <h2>Who we share it with</h2>
                    <p>We never sell your personal information. We share it only with:</p>
                    <ul>
                        <li><strong>Our own store teams</strong>, so the right shop can respond and carry out the work.</li>
                        <li><strong>Service providers</strong> that host the website and deliver email, under contracts that require them to protect your data.</li>
                        <li><strong>Professional advisers and authorities</strong> where we are legally required to do so, or to establish or defend a legal claim.</li>
                    </ul>
                    <p>Some providers may process data outside the UK. Where that happens we rely on UK-approved safeguards such as the UK International Data Transfer Addendum.</p>
                </section>

                <section id="retention">
                    <h2>How long we keep it</h2>
                    <ul>
                        <li><strong>Enquiries</strong> — up to 24 months after the last contact, then deleted or anonymised.</li>
                        <li><strong>Repair and warranty records</strong> — for the warranty period plus six years, to meet accounting and consumer law obligations.</li>
                        <li><strong>Wholesale enquiries</strong> — up to 24 months, or for the life of the trading relationship plus six years for financial records.</li>
                        <li><strong>Server logs</strong> — typically no more than 12 months.</li>
                    </ul>
                </section>

                <section id="rights">
                    <h2>Your rights</h2>
                    <p>Under the UK GDPR you can ask us to:</p>
                    <ul>
                        <li>confirm what personal data we hold about you and provide a copy;</li>
                        <li>correct information that is inaccurate or incomplete;</li>
                        <li>delete information we no longer need;</li>
                        <li>restrict or object to certain processing;</li>
                        <li>provide your data in a portable format;</li>
                        <li>withdraw consent at any time, where we relied on consent.</li>
                    </ul>
                    <p>
                        To exercise any of these rights, email
                        <a href="mailto:<?= e($stores[0]['email']) ?>"><?= e($stores[0]['email']) ?></a>. We will respond
                        within one month. We may need to confirm your identity before releasing information.
                    </p>
                </section>

                <section id="security">
                    <h2>How we protect it</h2>
                    <p>
                        Enquiries are sent over an encrypted connection and stored in a directory that is not publicly
                        accessible. Access is limited to staff who need it to do their job. Forms are protected against
                        cross-site request forgery and automated spam, and we keep software up to date.
                    </p>
                    <p>
                        No system is completely secure. If a breach is likely to affect your rights, we will notify you
                        and the Information Commissioner's Office without undue delay, as the law requires.
                    </p>
                </section>

                <section id="contact">
                    <h2>Contact and complaints</h2>
                    <p>
                        If you have a question about this policy or how we have handled your information, contact us at
                        <a href="mailto:<?= e($stores[0]['email']) ?>"><?= e($stores[0]['email']) ?></a> or write to
                        <?= e($stores[0]['address']) ?>. We will try to resolve the issue informally first.
                    </p>
                    <p>
                        You also have the right to complain to the Information Commissioner's Office (ICO) at
                        <a href="https://ico.org.uk" target="_blank" rel="noopener">ico.org.uk</a> or on 0303 123 1113.
                    </p>
                    <p class="text-xs text-muted">
                        This policy may be updated occasionally. The date at the top of the page shows the latest version.
                    </p>
                </section>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
