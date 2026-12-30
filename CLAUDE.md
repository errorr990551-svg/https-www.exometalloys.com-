# EXOMET ALLOYS website

## The quote form comes first (rule from the site owner)
- The popup form (`quote-popup.php`, `exomet/quote-popup.js`, `exomet/quote-popup.css`, `submit-quote.php`) is the most important part of the website. It must always work.
- It opens by itself within 1 second when a visitor opens the website. On the next pages of the same visit it waits 30 minutes, and after the form is sent one day.
- Do not change how it looks or behaves unless the owner asks for exactly that.
- Keep statistics, AI tools and other extras out of `exomet/quote-popup.js`. They go in their own files and listen for the `exquote` event.
- After every change to the website, before and after publishing, run `node includes/tests/popup.js <address>`. Do not publish when a check fails.
- Phone number, WhatsApp and email appear only after the form is sent. They must not be in any page, script or PDF.
