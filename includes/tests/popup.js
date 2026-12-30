// Tests the quote form as a visitor on a computer, a tablet and a phone. Run it after every change to the website:
//   node includes/tests/popup.js https://www.exometalloys.com
// Nothing is saved or emailed: the hidden field for bots is filled in, so the server answers without keeping the request.
const { chromium, devices } = require('playwright');
const site = (process.argv[2] || 'https://www.exometalloys.com').replace(/\/$/, '');
const local = /localhost|127\.0\.0\.1/.test(site);
const PAGES = ['/', '/inconel-625', '/inconel-625-wires', '/nickel-alloy-pipes', '/forgings', '/contact-us', '/no-such-page'];
const DEVICES = { computer: { viewport: { width: 1366, height: 768 } }, tablet: devices['iPad (gen 7)'], phone: devices['Pixel 7'] };
const BUTTONS = '.js-open-quote:visible, .ex-btn-quote:visible, [data-contact]:visible';
let checks = 0, failed = 0;
function check(ok, what) { checks++; if (!ok) { failed++; console.log('FAILED: ' + what); } }

(async () => {
  const browser = await chromium.launch(!local && process.env.HTTPS_PROXY ? { proxy: { server: process.env.HTTPS_PROXY } } : {});
  const isOpen = p => p.evaluate(() => document.getElementById('exQuotePopup').open);
  const jobs = [];
  for (const [name, options] of Object.entries(DEVICES)) {
    const { defaultBrowserType, ...device } = options;
    const start = async () => {
      const context = await browser.newContext({ ...device, timezoneId: 'Asia/Kolkata' });
      await context.route('**/*clarity.ms/**', r => r.abort()); // do not count this test as a visitor
      const page = await context.newPage();
      page.on('pageerror', e => check(false, name + ' script error on ' + page.url() + ': ' + e.message));
      return { context, page };
    };

    // It opens by itself, also when the visitor moves to another page, and then waits
    jobs.push(async () => {
      const { context, page } = await start();
      await page.goto(site + '/');
      await page.waitForTimeout(5000);
      check(!await isOpen(page), name + ': does not open at once');
      await page.goto(site + '/inconel-625');
      await page.waitForFunction(() => document.getElementById('exQuotePopup').open, null, { timeout: 12000 }).catch(() => {});
      check(await isOpen(page), name + ': opens by itself');
      await page.waitForTimeout(600); // it slides in
      const box = await page.locator('#exQuotePopup').boundingBox();
      const view = page.viewportSize();
      check(box && box.width > 300 && box.x >= 0 && box.x + box.width <= view.width + 1 && box.y >= 0 && box.y + box.height <= view.height + 1, name + ': fits on the screen ' + JSON.stringify(box));
      await page.click('.exq-close');
      check(!await isOpen(page), name + ': closes');
      await page.goto(site + '/grades');
      await page.waitForTimeout(4000);
      check(!await isOpen(page), name + ': does not open again at once');
      await page.evaluate(() => localStorage.setItem('exPopupNext', String(Date.now() - 1000)));
      await page.goto(site + '/forgings');
      await page.waitForTimeout(4000);
      check(await isOpen(page), name + ': opens again after the waiting time');
      await context.close();
    });

    // Every button opens it
    jobs.push(async () => {
      const { context, page } = await start();
      await page.goto(site + '/');
      await page.evaluate(() => localStorage.setItem('exPopupNext', String(Date.now() + 1e9)));
      for (const path of PAGES) {
        await page.goto(site + path);
        const buttons = page.locator(BUTTONS);
        const count = await buttons.count();
        check(count > 0, name + ' ' + path + ': has buttons');
        for (let i = 0; i < count; i++) {
          await buttons.nth(i).click({ timeout: 5000 }).catch(e => check(false, name + ' ' + path + ' button ' + i + ': ' + e.message.split('\n')[0]));
          const open = await isOpen(page);
          check(open, name + ' ' + path + ' button ' + i + ' opens the form');
          if (open) await page.click('.exq-close');
        }
      }
      await context.close();
    });

    // It can be filled in and sent
    jobs.push(async () => {
      const { context, page } = await start();
      await page.goto(site + '/');
      await page.locator(BUTTONS).first().click();
      const values = { name: 'Test Buyer', email: 'test@example.com', company: 'Test Company', phone: '+91 98765 00000', message: 'Test' };
      for (const key in values) await page.fill('#exQuotePopup [name=' + key + ']', values[key]);
      await page.evaluate(() => { document.querySelector('#exQuotePopup [name=website]').value = 'test'; });
      await page.click('#exQuotePopup .exq-submit');
      await page.waitForSelector('#exQuotePopup .exq-done:not([hidden])', { timeout: 20000 }).catch(() => {});
      check(await page.isVisible('#exQuotePopup .exq-done'), name + ': sending works');
      await context.close();
    });

    // It works when every other script of the website is missing or broken
    jobs.push(async () => {
      const { context, page } = await start();
      page.removeAllListeners('pageerror');
      await context.route(/\.js(\?|$)/, r => /quote-popup\.js/.test(r.request().url()) ? r.continue() : r.fulfill({ contentType: 'application/javascript', body: 'throw new Error("broken")' }));
      await page.goto(site + '/inconel-625');
      await page.evaluate(() => { window.clarity = function () { throw new Error('broken'); }; });
      await page.locator(BUTTONS).first().click();
      check(await isOpen(page), name + ': opens while other scripts are broken');
      await context.close();
    });
  }
  let next = 0;
  await Promise.all([...Array(6)].map(async () => { while (next < jobs.length) await jobs[next++]().catch(e => check(false, e.message.split('\n')[0])); }));
  await browser.close();
  console.log(site + ': ' + checks + ' checks, ' + failed + ' failed');
  process.exit(failed ? 1 : 0);
})();
