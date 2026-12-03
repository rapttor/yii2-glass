<?php

declare(strict_types=1);

namespace rapttor\glass;

use yii\helpers\ArrayHelper;

/**
 * Widget settings that make Yii2's own widgets print glass markup, for server-rendered pages without Vue (docs/PLAIN.md).
 * Use them with the core widgets (`yii\widgets\ActiveForm`, `GridView`, `LinkPager`), not the Bootstrap versions.
 *
 * ```php
 * $form = ActiveForm::begin(Config::form());
 * echo GridView::widget(Config::grid(['dataProvider' => $provider, 'columns' => [...]]));
 * ```
 *
 * Each method takes extra settings that win over the defaults (merged recursively).
 */
final class Config
{
    /** @param array<string, mixed> $extra */
    public static function form(array $extra = []): array
    {
        return ArrayHelper::merge([
            'options' => ['class' => 'form'],
            'errorCssClass' => 'has-error',
            'fieldConfig' => [
                'options' => ['class' => 'field'],
                'template' => "{label}\n<div class=\"field__box\">{input}</div>\n{hint}\n{error}",
                'labelOptions' => [],
                'inputOptions' => [],
                'hintOptions' => ['tag' => 'small'],
                'errorOptions' => ['tag' => 'small', 'class' => 'field__err'],
            ],
        ], $extra);
    }

    /** @param array<string, mixed> $extra */
    public static function grid(array $extra = []): array
    {
        return ArrayHelper::merge([
            'tableOptions' => ['class' => 'gtable'],
            'layout' => "<div class=\"gtable-wrap\">{items}</div>\n{summary}\n{pager}",
            'summaryOptions' => ['tag' => 'small'],
            'pager' => self::pager(),
        ], $extra);
    }

    /** @param array<string, mixed> $extra */
    public static function pager(array $extra = []): array
    {
        return ArrayHelper::merge([
            'options' => ['class' => 'chips'],
            'linkOptions' => ['class' => 'chip'],
            'activePageCssClass' => 'on',
            'disabledListItemSubTagOptions' => ['class' => 'chip ghost'],
        ], $extra);
    }
}
