<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;

if (Loader::includeModule('highloadblock')) {
    $hlblockId = 1;
    $hlblock = HighloadBlockTable::getById($hlblockId)->fetch();
    $entity = HighloadBlockTable::compileEntity($hlblock);
    $entityDataClass = $entity->getDataClass();
    $rsData = $entityDataClass::getList(["select" => ["ID", "UF_ICON_SVG", "UF_TITLE_ADVANTAGE", "UF_DESCRIPT_ADVANTAGE", "UF_ADVANTAGE_SORT"], "order" => ["UF_ADVANTAGE_SORT" => "ASC"], "filter" => []]);
}
?>

<?php if ($rsData->getSelectedRowsCount() > 0) : ?>
    <div class="benefits__swiper_wrapper">
        <div class="benefits__swiper swiper" data-swiper="benefits">
            <div class="benefits__track swiper-wrapper">
                <?php while ($arItem = $rsData->fetch()) :?>
                    <article class="benefit-card benefit-card--nutrition swiper-slide">
                        <span class="benefit-card__icon"><img src="<?=CFile::GetPath($arItem["UF_ICON_SVG"])?>" alt="" /></span>
                        <h3><?=htmlspecialcharsbx($arItem["UF_TITLE_ADVANTAGE"])?></h3>
                        <p><?=htmlspecialcharsbx($arItem["UF_DESCRIPT_ADVANTAGE"])?></p>
                    </article>
                <?php endwhile;?>
            </div>
            <button class="swiper-arrow swiper-arrow--prev benefits-prev" type="button" aria-label="Предыдущий слайд"></button>
            <button class="swiper-arrow swiper-arrow--next benefits-next" type="button" aria-label="Следующий слайд"></button>
        </div>
    </div>
<?php endif; ?>