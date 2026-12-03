# The glass look without Vue

For server-rendered pages (Yii2 views, static HTML). The same stylesheet and class names as the Vue components, plus plain-HTML recipes. Live: `examples/plain/index.html`
(`http://127.0.0.1:8099/examples/plain/` with `php -S 127.0.0.1:8099 -t .`, or https://rapttor.github.io/yii2-glass/examples/plain/).

Read `AGENTS.md` first: the look rules (tokens, light and dark, 320 px first, one focus ring, no page colour) hold here too.

## When to use which

| Page | Use |
|---|---|
| Landing, sign-in, settings, forms, lists, reports, mails of a normal Yii2 app | **Plain HTML** (this file) |
| App-like screens: drag and drop, panels and docks, live tables, charts, editors, menus that open over the page | **Vue** (`README.md`, `createGlassApp()`) |

A site can mix them: plain pages for most routes, one Vue page where the interaction needs it. Both read the same saved appearance only if they use the same `storage` name (`glass.lite` and `glass.prefs` differ: set the look in the plain pages, or pass the same look to both).

## The page

`<body class="v4 v5" data-scheme="dark">`, then the picture and the veil, then your markup:

```html
<link rel="stylesheet" href="…/assets/css/glass.css">
<body class="v4 v5" data-scheme="dark">
<div class="v4__bg" aria-hidden="true"></div><div class="v4__veil" aria-hidden="true"></div>
<div class="shell6 wide mini"><div class="col5">
    <header class="top5">…</header>
    <main class="main5"><div class="page"> <section class="holder">…</section> </div></main>
</div></div>
<script type="module">import { glassLite } from '…/js/glass/lite.js'; glassLite({storage: 'myapp'});</script>
```

`glassLite()` applies the saved look (light, dark or auto, picture, preset, accent) and keeps the choice in `localStorage` (`<storage>.lite`). Options: `scheme`, `bg`, `preset`, `accent`, `backgrounds`.
Put a one-line script at the start of `<body>` that sets `document.body.dataset.scheme` from the saved choice, or the page flashes dark before the module runs (the Yii2 layout does this).

Buttons you can drop in anywhere:

| Attribute | Effect |
|---|---|
| `data-glass-flip` | light ⇄ dark |
| `data-glass-scheme="auto"` (or `dark`, `light`) | set the mode |
| `data-glass-preset="liquid"` | `neumorphic`, `glass`, `liquid`, `deep`, `reflective` |
| `data-glass-bg="aurora"` | `room`, `dusk`, `aurora`, `paper`, `theme` |
| `data-glass-accent="#3b6cf0"` | accent colour |
| `data-glass-open="#sheet"` / `data-glass-close` | open or close a `<dialog class="sheet">` |

## Yii2

```php
// controller or view
$this->layout = '@rapttor/glass/views/layout';
$this->params['glass'] = ['brand' => 'Acme', 'nav' => [['Orders', ['/order/index']], ['Customers', ['/customer/index']]], 'storage' => 'acme'];
```

The layout prints the page above, the nav as tabs (the current route is marked), flash messages as toasts, and no Vue. Keys: `brand`, `logo`, `home`, `nav`, `actions` (HTML for the top bar), `storage`, `look`, `nonce`.
With `rapttor/yii2-themes` registered, the page also carries the user's colour set. Put it behind sign-in like any other page.

Core Yii2 widgets print glass markup with `rapttor\glass\Config` (use `yii\widgets\ActiveForm`, not the Bootstrap one):

```php
use rapttor\glass\Config;
$form = ActiveForm::begin(Config::form());
echo $form->field($model, 'customer')->textInput()->hint('As on the invoice');
echo $form->field($model, 'status')->dropDownList($statuses);
echo Html::submitButton('Save', ['class' => 'btn primary']);
ActiveForm::end();

echo GridView::widget(Config::grid(['dataProvider' => $provider, 'columns' => ['id', 'customer', ['attribute' => 'total', 'contentOptions' => ['class' => 'num']]]]));
```

A switch or a checkbox: `<label class="tog"><span>Label</span><?= Html::activeCheckbox($model, 'gift', ['class' => 'tog__in', 'role' => 'switch', 'label' => false]) ?></label>`.
Do not load Bootstrap CSS on a glass page: `.btn`, `.badge`, `.card` and `.form-control` would fight. Bootstrap class → glass: `btn btn-primary` → `btn primary`, `btn-danger` → `btn danger`, `card` → `gcard`, `form-control` → `field__box` around the input, `badge bg-success` → `badge b-g`, `alert` → `toast` (or `k-alert`), `table` → `gtable`, `nav-tabs` → `seg plain`, `pagination` → `chips`.

## Recipes

| Need | Markup |
|---|---|
| Section | `<section class="holder"><header class="holder__h"><div><h3>Title</h3><p>Sub</p></div><div class="holder__a">buttons</div></header>…</section>` |
| Card (inside a holder) | `<div class="gcard">…</div>`; clickable: `<a class="gcard tap" href>` |
| Stat | `<div class="gcard stat"><div class="stat__t"><small>Revenue</small></div><b class="big">$12.4k</b><span class="badge b-g">+8%</span></div>` in `<div class="grid kpis">` |
| Buttons | `btn`, `btn primary`, `btn danger`; as links `<a class="btn">`; icon only `<button class="icon-btn" aria-label="…"><svg class="ico" …>` |
| Badge | `badge` plus `b-g` (green), `b-y`, `b-r`, `b-b`, `b-n` |
| Avatar | `<span class="av" style="width:34px;height:34px;--h:210">AB</span>` (hue 0 to 360) |
| Chips, filters | `<div class="chips"><a class="chip on" href>All</a><a class="chip" href>Open</a></div>` |
| Tabs, switch of views | `<div class="seg plain"><a href aria-current="page">One</a><a href>Two</a></div>` |
| Radio group | `<div class="seg plain" role="radiogroup"><label><input type="radio" name="d" checked>One</label>…</div>` |
| Text field | `<label class="field"><span>Label</span><div class="field__box"><input name="x"></div><small>Hint</small></label>`; also `select`, `textarea` inside the box |
| Two columns of fields | `<div class="row2">…</div>` |
| Switch | `<label class="tog"><span>Label</span><input class="tog__in" type="checkbox" role="switch"></label>` |
| Checkbox, radio | `<label class="cb"><input type="checkbox"><i></i></label>` (`cb radio` for a radio) |
| Slider | `<label class="slider"><span>Discount<b>10%</b></span><input type="range" min="0" max="50" value="10"></label>` (`glassLite` keeps the fill) |
| Progress | `<div class="prog"><i style="width:54%"></i></div>` (`prog g`, `prog y`) |
| Table | `<div class="gtable-wrap"><table class="gtable"><thead>…</thead><tbody>…</tbody></table></div>`, numbers `class="num"` |
| List | `<ul class="feed"><li><div><b>Title</b><small>Detail</small></div><span class="badge">Open</span></li></ul>` |
| Accordion | `<details class="acc"><summary class="acc__h"><span><b>Title</b><small>Sub</small></span><svg class="ico acc__c">…</svg></summary><div class="acc__b">…</div></details>` |
| Modal sheet | `<dialog class="sheet" id="x"><header class="sheet__h"><h3>Title</h3><button class="icon-btn" data-glass-close aria-label="Close">…</button></header><div class="sheet__b">…</div></dialog>`, opened with `data-glass-open="#x"` |
| Flash message | `<div class="glass-flash" role="status"><div class="toast">Saved</div></div>` (`toast err` for errors) |
| Empty state | `<div class="empty"><p>Nothing here yet</p></div>` |
| Form layout | `<form class="form">` stacks fields; `<div class="actions">` right-aligns the buttons |
| Text blocks | `<div class="prose">` for headings, paragraphs, lists |

Icons: inline `<svg class="ico" width="20" height="20" viewBox="0 0 24 24"><path d="…"/></svg>`; paths are in `assets/js/glass/ui.js` (`PATHS`) and in the Bootstrap Icons and Lucide sets under `assets/js/vendor/ext/`.

## Keep

- Everything in a `holder`, `gcard` or `top5`; never a coloured page or container. Text sits on those, not on the bare picture.
- Native elements first (`details`, `dialog`, `label` + `input`, links): they work without JavaScript and with the keyboard.
- Tables scroll sideways inside `gtable-wrap` on a phone. Check 320 px.
- Light and dark and a bright picture (`data-glass-bg="paper"`) before you call a page done.
- Anything that needs scripting beyond the table above (sorting, drag and drop, charts, panels) is a reason to use a Vue page, not to write a second kit.
