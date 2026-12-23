# Plandalf for Chyrp Lite

Add a Buy button, an inline Checkout or a Deadline timer. Sellers need a Plandalf account. Free for your first $2k in sales.

The browser loads Plandalf's script at `https://<host>/js/plandalf-sdk.js` asynchronously once on pages with an element, or on every page if enabled. No API key or server requests to Plandalf are needed. For Deadline timers use your shop's own host. See https://plandalf.com/docs/help/troubleshooting#csp for content security policy settings.

Setup guide with screenshots: https://plandalf.com/docs/websites/chyrp-lite

Download [1.0.0](https://github.com/plandalf/chyrp-plandalf/releases/download/v1.0.0/chyrp-plandalf-1.0.0.zip). Extract the plandalf folder into modules. In Extend, open Modules and enable Plandalf. In Settings, open Plandalf. The defaults are admin.plandalf.dev, Live and Load on every page off.

Use a comment tag on its own line, separated by blank lines, in a text post or page. Choose the type first, then enter the Checkout link (slug or URL) or Timer slug. Replace the examples with your values.

```html
<!-- plandalf {"type":"checkout","link":"course","label":"Buy now","frame":"modal","size":"standard","align":"center","class":"buy","timer":"spring"} -->

<!-- plandalf {"type":"embed","link":"course","mode":"live"} -->

<!-- plandalf {"type":"timer","timer":"spring","show":"inline"} -->
```

- checkout creates a Buy button. Button text uses label, CSS class uses class and Alignment uses align (left, center or right). Remove timer unless applying a Timer slug.
- Opens as (frame) modal (Centred box), slideout (Panel from the side), bottom (Sheet from the bottom) or fullscreen (Full screen).
- Checkout size (size) is standard, compact, wide or fullscreen.
- embed places the Checkout in the page.
- timer creates a Deadline timer. Shows as (show) inline (In the page), bar (Floating bar) or banner (Strip at the top of the page).
- Omit mode for the site default or choose live or test on either Checkout type.

Mode: add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.

The module extends the bundled Content Security Policy on pages loading the script, including external payment resources and inline styles. Use trusted authors. Custom policies need manual configuration. Disable the module before removing its folder. Tags revert to invisible comments.

Ran php84 test.php and served Chyrp Lite 2026.03.01 with SQLite and Blossom on PHP 8.4.19. Checked signed-out HTML for four pages and a text post, reinstall, removal and response headers. MIT licence.
