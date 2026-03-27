<?php

declare(strict_types=1);

use MaskuLabs\InertiaYii\Assets\ViteAsset;
use Yiisoft\Html\Html;
use MaskuLabs\InertiaPsr\Ssr\Response;

/**
 * @var \App\Shared\ApplicationParams $applicationParams
 * @var Yiisoft\Aliases\Aliases $aliases
 * @var Yiisoft\Assets\AssetManager $assetManager
 * @var string $content
 * @var string|null $csrf
 * @var Yiisoft\View\WebView $this
 * @var Yiisoft\Router\CurrentRoute $currentRoute
 * @var Yiisoft\Router\UrlGeneratorInterface $urlGenerator
 * @var ViteAsset $viteAsset
 * @var Response|null $ssrResponse
 */

$assetManager->registerCustomized(
    $viteAsset::class,
    $viteAsset->getConfiguration(),
);

$this->addCssFiles($assetManager->getCssFiles());
$this->addCssStrings($assetManager->getCssStrings());
$this->addJsFiles($assetManager->getJsFiles());
$this->addJsStrings($assetManager->getJsStrings());
$this->addJsVars($assetManager->getJsVars());

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="<?= Html::encode($applicationParams->locale) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= $this->getTitle() ? Html::tag('title', $this->getTitle()) : '' ?>
    <?php $this->head() ?>
    <?= $ssrResponse?->head ?? '' ?>
</head>
<body>
<?php $this->beginBody() ?>
<?= $ssrResponse?->body ?? $content ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
