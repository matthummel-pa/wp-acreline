/**
 * Browser checks for a throwaway site running Acreline with the demo content.
 *
 *   npm i --no-save playwright axe-core
 *   npx playwright install chromium
 *   BASE_URL=http://localhost:8080 node tests/browser/compat.mjs
 *
 * Needs the demo content, a published page "sample-page" made of core blocks, and
 * admin/admin123 (ADMIN_USER / ADMIN_PASS). It creates two draft pages. Never point
 * it at a live site.
 */
import { createRequire } from 'node:module';
import { readFileSync } from 'node:fs';

const require = createRequire(import.meta.url);
const { chromium } = require('playwright');
const axe = readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');

const base = process.env.BASE_URL || 'http://localhost:8080';
const host = new URL(base).hostname;
if (!['localhost', '127.0.0.1'].includes(host)) throw new Error(`Refusing to run against ${host}`);

const failures = [];
let passed = 0;
function check(name, ok, detail = '') {
  if (ok) passed++;
  else {
    failures.push(name);
    console.log(`FAIL  ${name}  ${typeof detail === 'string' ? detail : JSON.stringify(detail)}`);
  }
}

// The browser's own messages. Everything else must be silent.
const ignore = /ERR_TUNNEL|ERR_INTERNET|ERR_NAME|sandbox attribute|unload is not allowed|added to the iframe incorrectly/;

const browser = await chromium.launch();

async function open(context) {
  const page = await context.newPage();
  page.problems = [];
  page.on('console', (m) => {
    if (['error', 'warning'].includes(m.type()) && !ignore.test(m.text()) && !/status of 404/.test(m.text())) page.problems.push(m.text().slice(0, 200));
  });
  page.on('pageerror', (e) => page.problems.push(`uncaught: ${e.message.slice(0, 200)}`));
  page.on('response', (r) => {
    if (r.status() >= 400 && r.url().startsWith(base) && r.request().resourceType() !== 'document') page.problems.push(`${r.status()} ${r.url()}`);
  });
  return page;
}

/* ── Front end: every template, phone and desktop ─────────── */
const paths = ['/', '/listings/', '/listing/north-ridge-porch-colonial/', '/areas/', '/guide/', '/agents/', '/agent/renee-musselman/',
  '/contact/', '/book/', '/blog/', '/first-time-buyer-checklist/', '/acreline-features-guide/', '/sample-page/', '/?s=home', '/?s=zzzz', '/category/uncategorized/', '/not-a-page/'];

async function front([path, width]) {
  const context = await browser.newContext({ viewport: { width, height: 900 } });
  const page = await open(context);
  const name = `${path} ${width}px`;
  const response = await page.goto(base + path);
  await page.waitForTimeout(500);
  // Sections fade in as they scroll into view. axe skips them until they have.
  await page.evaluate(async () => {
    for (let y = 0; y < document.body.scrollHeight; y += 600) {
      scrollTo({ top: y, behavior: 'instant' });
      await new Promise((r) => setTimeout(r, 60));
    }
    scrollTo({ top: 0, behavior: 'instant' });
  });
  await page.waitForTimeout(900);

  check(`${name}: status`, response.status() === (path === '/not-a-page/' ? 404 : 200), String(response.status()));
  const seen = await page.evaluate(() => {
    const gutter = [...document.querySelectorAll('main, aside.sidebar')].flatMap((root) => {
      const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
      const out = [];
      next: while (walker.nextNode()) {
        const el = walker.currentNode.parentElement;
        if (!walker.currentNode.data.trim() || el.closest('script, style, .screen-reader-text, .visually-hidden') || !el.checkVisibility()) continue;
        // A wide table scrolls inside its own box.
        for (let p = el; p !== root; p = p.parentElement) if (/auto|scroll/.test(getComputedStyle(p).overflowX)) continue next;
        const range = document.createRange();
        range.selectNodeContents(walker.currentNode);
        const box = range.getBoundingClientRect();
        if (box.width && (box.left < 12 || box.right > innerWidth - 12)) out.push(`${el.tagName}.${el.className}: ${walker.currentNode.data.trim().slice(0, 40)}`);
      }
      return out;
    });
    const bare = [...document.querySelectorAll('main :is(input:not([type=hidden],[type=checkbox],[type=radio],[type=submit]),textarea)')]
      .filter((f) => f.checkVisibility() && getComputedStyle(f).borderTopWidth === '0px').map((f) => f.name);
    return {
      h1: document.querySelectorAll('h1').length,
      overflow: document.documentElement.scrollWidth - innerWidth,
      leaked: document.body.innerText.match(/<!-- wp:|\\n|(Warning|Notice|Deprecated|Fatal error): .*/)?.[0] ?? '',
      gutter: gutter.slice(0, 3),
      bare,
    };
  });
  check(`${name}: one h1`, seen.h1 === 1, String(seen.h1));
  check(`${name}: no sideways scroll`, seen.overflow <= 0, `${seen.overflow}px`);
  check(`${name}: no code or notices in the text`, seen.leaked === '', seen.leaked);
  check(`${name}: text keeps a side margin`, seen.gutter.length === 0, seen.gutter);
  check(`${name}: form fields have a visible edge`, seen.bare.length === 0, seen.bare);
  check(`${name}: console is clean`, page.problems.length === 0, page.problems.slice(0, 3));

  await page.evaluate(axe);
  const violations = await page.evaluate(async () => (await window.axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa'] }))
    .violations.flatMap((v) => v.nodes.map((n) => `${v.id}: ${n.target.join(' ')} ${n.any[0]?.message ?? ''}`)));
  check(`${name}: axe`, violations.length === 0, violations.slice(0, 3));
  await context.close();
}

const queue = paths.flatMap((p) => [[p, 320], [p, 768], [p, 1280]]);
const fronts = Promise.all(Array.from({ length: 6 }, async () => {
  while (queue.length) await front(queue.shift());
}));

/* ── Editor: every block and pattern inserts, previews, saves and reopens ─── */
const admin = await browser.newContext({ viewport: { width: 1400, height: 1000 } });
const login = await open(admin);
await login.goto(`${base}/wp-login.php`);
await login.fill('#user_login', process.env.ADMIN_USER || 'admin');
await login.fill('#user_pass', process.env.ADMIN_PASS || 'admin123');
await login.click('#wp-submit');
await login.waitForURL(/wp-admin/);

const editorState = (page) => page.evaluate(() => {
  const invalid = [];
  const walk = (blocks) => blocks.forEach((b) => {
    if (!b.isValid) invalid.push(b.name);
    walk(b.innerBlocks);
  });
  walk(wp.data.select('core/block-editor').getBlocks());
  const canvas = document.querySelector('iframe[name="editor-canvas"]')?.contentDocument ?? document;
  return {
    count: wp.data.select('core/block-editor').getBlocks().length,
    invalid,
    broken: [...canvas.querySelectorAll('.block-editor-warning, .components-placeholder.is-error, .components-notice.is-error')].map((e) => e.innerText.slice(0, 120)).filter((m) => !m.includes('only be used once')),
    loose: wp.data.select('core/block-editor').getBlocks().filter((b) => b.name === 'core/freeform').length,
  };
});
const editorReady = async (page) => {
  await page.waitForFunction(() => window.wp?.data?.select('core/editor')?.getCurrentPostId?.() && wp.blocks.getBlockTypes().some((t) => t.name.startsWith('acreline/')));
  await page.waitForTimeout(1500);
};

async function editor(kind) {
  const page = await open(admin);
  await page.goto(`${base}/wp-admin/post-new.php?post_type=page`);
  await editorReady(page);
  const expected = await page.evaluate(async (k) => {
    const { createBlock, getBlockTypes, parse } = wp.blocks;
    const patterns = k === 'patterns' ? (await wp.apiFetch({ path: '/wp/v2/block-patterns/patterns' })).filter((p) => p.name.startsWith('acreline/')) : [];
    const blocks = k === 'patterns' ? patterns.flatMap((p) => parse(p.content)) : getBlockTypes().filter((t) => t.name.startsWith('acreline/')).map((t) => createBlock(t.name));
    wp.data.dispatch('core/editor').editPost({ title: `Compat ${k}` });
    wp.data.dispatch('core/block-editor').resetBlocks(blocks);
    return blocks.length;
  }, kind);
  await page.waitForTimeout(6000);
  const inserted = await editorState(page);
  check(`editor ${kind}: found some`, expected > 0, String(expected));
  check(`editor ${kind}: all ${expected} valid, previews render`, !inserted.invalid.length && !inserted.broken.length, inserted);
  check(`editor ${kind}: no stray text between blocks`, inserted.loose === 0, String(inserted.loose));
  const id = await page.evaluate(async () => {
    await wp.data.dispatch('core/editor').savePost();
    return wp.data.select('core/editor').didPostSaveRequestSucceed() ? wp.data.select('core/editor').getCurrentPostId() : 0;
  });
  check(`editor ${kind}: saves`, id > 0);
  await page.goto(`${base}/wp-admin/post.php?post=${id}&action=edit`);
  await editorReady(page);
  const reopened = await editorState(page);
  check(`editor ${kind}: reopens valid`, reopened.count === expected && !reopened.invalid.length, reopened);
  check(`editor ${kind}: console is clean`, page.problems.length === 0, page.problems.slice(0, 3));
  await page.goto(`${base}/?page_id=${id}&preview=true`);
  check(`editor ${kind}: front end has no code in the text`, !/<!-- wp:|\\n/.test(await page.innerText('main')));
  await page.close();
}
await Promise.all([fronts, editor('blocks'), editor('patterns')]);

/* ── The media library opens from an Image block ──────────────────────────── */
{
  const page = await open(admin);
  await page.goto(`${base}/wp-admin/post-new.php?post_type=page`);
  await editorReady(page);
  check('editor: theme script leaves Underscore alone', await page.evaluate(() => typeof window._?.isArray === 'function'));
  await page.evaluate(() => {
    wp.data.dispatch('core/preferences').set('core/edit-post', 'welcomeGuide', false);
    wp.data.dispatch('core/block-editor').insertBlocks(wp.blocks.createBlock('core/image'));
  });
  await page.frameLocator('iframe[name="editor-canvas"]').getByRole('button', { name: 'Media Library' }).click();
  await page.waitForTimeout(2000);
  check('editor: media library opens', await page.locator('.media-modal').first().isVisible());
  await page.close();
}

/* ── Appearance keeps its own screens, before and after the Freemius opt-in ── */
{
  const page = await open(admin);
  await page.goto(`${base}/wp-admin/themes.php`);
  const links = await page.evaluate(() => [...document.querySelectorAll('#menu-appearance .wp-submenu a')].map((a) => a.getAttribute('href')));
  check('admin: Appearance lists its screens', links.includes('themes.php') && ['nav-menus.php', 'widgets.php', 'customize.php', 'themes.php?page=acreline-settings'].every((h) => links.some((l) => l.startsWith(h))), links);
  await page.close();
}

/* ── Admin screens ─────────────────────────────────────────────────────────── */
for (const screen of ['themes.php?page=acreline-settings', 'themes.php?page=acreline-support', 'tools.php?page=ks-seed-demo', 'tools.php?page=ks-migrate-blocks', 'edit.php?post_type=page', 'edit.php?post_type=listing', 'edit.php?post_type=agent', 'edit.php?post_type=booking', 'customize.php']) {
  const page = await open(admin);
  const response = await page.goto(`${base}/wp-admin/${screen}`);
  await page.waitForTimeout(500);
  check(`admin ${screen}`, response.status() === 200 && !page.problems.length && !/(Warning|Fatal error): /.test(await page.innerText('body')), page.problems);
  await page.close();
}

await browser.close();
console.log(`\n${passed} passed, ${failures.length} failed`);
process.exit(failures.length ? 1 : 0);
