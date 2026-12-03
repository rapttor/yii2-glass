<?php

declare(strict_types=1);

use rapttor\glass\GlassAsset;
use yii\helpers\Html;
use yii\helpers\Json;

/**
 * Layout for server-rendered pages in the glass look, no Vue: `$this->layout = '@rapttor/glass/views/layout';`
 * Set in the view or controller (all optional):
 *   $this->params['glass'] = ['brand' => 'Acme', 'logo' => 'A', 'home' => ['/site/index'], 'nav' => [['Orders', ['/order/index']], ...],
 *                             'storage' => 'acme', 'look' => ['scheme' => 'auto', 'preset' => 'glass'], 'nonce' => $nonce]
 * The active link is the one whose route is the current one. Pages put `.page`, `.holder`, `.gcard` ... in the content (docs/PLAIN.md).
 *
 * @var yii\web\View $this
 * @var string $content
 */

$g = ($this->params['glass'] ?? []) + ['brand' => Yii::$app->name, 'logo' => null, 'home' => Yii::$app->homeUrl, 'nav' => [], 'storage' => 'glass', 'look' => [], 'nonce' => null, 'actions' => ''];
$base = GlassAsset::register($this)->baseUrl;
$themes = Yii::$app->has('themes') ? Yii::$app->get('themes') : null;
$identity = null;
try {
    $identity = $themes !== null && Yii::$app->has('user') ? Yii::$app->get('user')->identity : null;
} catch (\yii\base\InvalidConfigException) {
}
$attributes = $themes !== null && method_exists($themes, 'prepare') ? $themes->prepare($this, $identity) : '';
$nonce = $g['nonce'] !== null ? ['nonce' => $g['nonce']] : [];
$logo = $g['logo'] ?? mb_strtoupper(mb_substr((string) $g['brand'], 0, 1));
$route = Yii::$app->controller !== null ? '/' . Yii::$app->controller->route : '';
$active = static fn ($url): bool => is_array($url) && isset($url[0]) && '/' . ltrim((string) $url[0], '/') === $route;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>"<?= $attributes === '' ? '' : ' ' . $attributes ?>>
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title ?? Yii::$app->name) ?></title>
    <?php $this->head() ?>
</head>
<body class="v4 v5" data-scheme="dark">
<?php $this->beginBody() ?>
<?= Html::script('(function(){try{var p=JSON.parse(localStorage.getItem(' . Json::htmlEncode($g['storage'] . '.lite') . '))||{},s=p.scheme||' . Json::htmlEncode($g['look']['scheme'] ?? 'dark') . ';document.body.dataset.scheme=s==="auto"?(matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light"):s}catch(e){}})()', $nonce) ?>

<div class="v4__bg" aria-hidden="true"></div>
<div class="v4__veil" aria-hidden="true"></div>
<div class="shell6 wide mini">
    <div class="col5">
        <header class="top5">
            <div class="top5__l">
                <a class="brand6" href="<?= Html::encode(is_array($g['home']) ? \yii\helpers\Url::to($g['home']) : (string) $g['home']) ?>"><span class="logo5"><?= Html::encode($logo) ?></span><span class="brand6__t"><?= Html::encode((string) $g['brand']) ?></span></a>
                <?php if ($g['nav'] !== []): ?>
                <nav class="glass-nav" aria-label="Main"><div class="seg plain">
                    <?php foreach ($g['nav'] as [$label, $url]): ?>
                        <?= Html::a(Html::encode($label), $url, $active($url) ? ['aria-current' => 'page'] : []) ?>
                    <?php endforeach ?>
                </div></nav>
                <?php endif ?>
            </div>
            <div class="top5__a">
                <button type="button" class="icon-btn" data-glass-flip aria-label="Light or dark mode"><svg class="ico" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg></button>
                <?= $g['actions'] ?>
            </div>
        </header>
        <?php $session = Yii::$app->session; foreach (($session->getIsActive() || $session->getHasSessionId()) ? $session->getAllFlashes(true) : [] as $type => $messages): ?>
            <div class="glass-flash" role="status"><?php foreach ((array) $messages as $m): ?><div class="toast<?= $type === 'error' || $type === 'danger' ? ' err' : '' ?>"><?= Html::encode((string) $m) ?></div><?php endforeach ?></div>
        <?php endforeach ?>
        <main class="main5"><?= $content ?></main>
    </div>
</div>
<?= Html::script('import { glassLite } from ' . Json::htmlEncode("$base/js/glass/lite.js") . '; glassLite(' . Json::htmlEncode(['storage' => $g['storage']] + $g['look']) . ');', ['type' => 'module'] + $nonce) ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
