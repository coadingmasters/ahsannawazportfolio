/**
 * Asset build.
 *
 *   1. Bundles each page's stylesheets into one file, in the same order the
 *      page used to link them, so a page costs one blocking request rather
 *      than five or six.
 *   2. Minifies the result with lightningcss (already a Vite dependency, and
 *      a real parser — these stylesheets carry data: URIs, calc() and custom
 *      properties that a regex minifier mangles).
 *   3. Also emits standalone minified copies, so anything still linking an
 *      individual file keeps working.
 *
 * Output lands in public/dist/css and is committed: Hostinger's process
 * limits stop a bundler running there, so the build happens here.
 */
import { transform } from 'lightningcss';
import { readdirSync, readFileSync, writeFileSync, mkdirSync } from 'node:fs';
import { join } from 'node:path';

const SRC = 'public/css';
const OUT = 'public/dist/css';

// Order matters: later files override earlier ones.
const BUNDLES = {
  // Pages with the 3D design share no stylesheet with the older ones,
  // apart from the header, the footer and the side menu, which every page has.
  welcome: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-say', 'premium-hero', 'premium-screen', 'premium-ring', 'clock', 'consult', 'scrollbar'],
  about: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-hero', 'clock', 'consult', 'scrollbar'],
  skills: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'premium-services', 'premium-skills', 'premium-hero', 'faqs', 'clock', 'consult', 'scrollbar'],
  projects: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'premium-services', 'premium-skills', 'premium-screen', 'premium-projects', 'select', 'premium-hero', 'clock', 'consult', 'scrollbar'],
  project: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'premium-services', 'premium-skills', 'premium-screen', 'premium-projects', 'premium-project', 'faqs', 'clock', 'consult', 'scrollbar'],
  contact: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'select', 'premium-hero', 'faqs', 'scrollbar'],
  services: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'premium-services', 'premium-hero', 'faqs', 'clock', 'consult', 'scrollbar'],
  packages: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-real', 'premium-offer', 'faqs', 'clock', 'consult', 'scrollbar'],
  book: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-offer', 'select', 'clock', 'premium-book', 'premium-call', 'faqs', 'scrollbar'],
  detail: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-real', 'premium-offer', 'premium-detail', 'faqs', 'clock', 'consult', 'scrollbar'],
  cost: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-offer', 'premium-cost', 'faqs', 'clock', 'consult', 'scrollbar'],
  hubspot: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-offer', 'premium-cost', 'premium-hubspot', 'faqs', 'clock', 'consult', 'scrollbar'],
  'mail-check': ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-offer', 'premium-cost', 'premium-hubspot', 'premium-mail-check', 'faqs', 'clock', 'consult', 'scrollbar'],
  demo: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-offer', 'premium-cost', 'premium-hubspot', 'premium-demo', 'faqs', 'clock', 'consult', 'scrollbar'],
  usa: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-hero', 'premium-packs', 'premium-real', 'premium-offer', 'premium-usa', 'faqs', 'clock', 'consult', 'scrollbar'],
  blog: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'premium-services', 'premium-skills', 'premium-screen', 'premium-projects', 'premium-project', 'premium-blog', 'premium-hero', 'faqs', 'clock', 'consult', 'scrollbar'],
  process: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'premium-services', 'premium-skills', 'premium-screen', 'premium-projects', 'premium-project', 'premium-blog', 'premium-article', 'premium-process', 'premium-hero', 'faqs', 'clock', 'consult', 'scrollbar'],
  post: ['header', 'footer', 'drawer', 'chat', 'premium', 'premium-about', 'premium-contact', 'premium-services', 'premium-skills', 'premium-screen', 'premium-projects', 'premium-project', 'premium-blog', 'premium-article', 'clock', 'consult', 'scrollbar'],
  whatsapp: ['header', 'footer', 'drawer', 'premium', 'premium-about', 'premium-contact', 'premium-talk', 'scrollbar'],
  faq: ['header', 'footer', 'drawer', 'chat', 'premium', 'faqs', 'clock', 'consult', 'scrollbar'],
  privacy: ['header', 'footer', 'drawer', 'chat', 'premium', 'legal', 'scrollbar'],
  terms: ['header', 'footer', 'drawer', 'chat', 'premium', 'legal', 'scrollbar'],
  lost: ['header', 'footer', 'drawer', 'chat', 'premium', 'lost', 'scrollbar'],
  sitemap: ['fonts', 'theme', 'welcome', 'home', 'header', 'footer', 'drawer', 'chat', 'older', 'scrollbar'],
  admin: ['theme', 'admin', 'select', 'admin-shell', 'admin-dash', 'admin-work', 'admin-post', 'admin-skill', 'admin-say', 'admin-news', 'admin-meet', 'scrollbar'],
};

mkdirSync(OUT, { recursive: true });

const targets = { chrome: 100 << 16, firefox: 100 << 16, safari: 15 << 16 };

function minify(name, code) {
  try {
    return transform({ filename: name, code, minify: true, targets }).code;
  } catch (err) {
    // Ship it unchanged rather than dropped — a bigger file beats a broken page.
    console.error(`  ! ${name}: ${err.message.split('\n')[0]} — kept as-is`);
    return code;
  }
}

const kb = (n) => (n / 1024).toFixed(1) + ' KiB';

console.log('  bundles');
let inTotal = 0;
let outTotal = 0;
for (const [page, parts] of Object.entries(BUNDLES)) {
  const joined = parts
    .map((p) => `/* ---- ${p}.css ---- */\n` + readFileSync(join(SRC, `${p}.css`), 'utf8'))
    .join('\n');
  const buf = Buffer.from(joined);
  const out = minify(`page-${page}.css`, buf);
  writeFileSync(join(OUT, `page-${page}.css`), out);
  inTotal += buf.length;
  outTotal += out.length;
  console.log(
    `    page-${page}.css`.padEnd(26) +
      `${parts.length} files  ${kb(buf.length).padStart(9)} → ${kb(out.length).padStart(9)}`
  );
}

console.log('  standalone');
for (const file of readdirSync(SRC).filter((f) => f.endsWith('.css'))) {
  const code = readFileSync(join(SRC, file));
  writeFileSync(join(OUT, file), minify(file, code));
}

console.log(`  TOTAL bundled ${kb(inTotal)} → ${kb(outTotal)} (saved ${kb(inTotal - outTotal)})`);
