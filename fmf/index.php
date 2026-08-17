<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Мебельная компания");

use Bitrix\Main\Loader;
use Bitrix\Highloadblock\HighloadBlockTable;

if (Loader::includeModule('highloadblock')) {
    $advBlockId = 1;
    $advBlock = HighloadBlockTable::getById($advBlockId)->fetch();
    $advEntity = HighloadBlockTable::compileEntity($advBlock);
    $advEntityDataClass = $advEntity->getDataClass();
    $advData = $advEntityDataClass::getList(["select" => ["ID", "UF_ICON_SVG", "UF_TITLE_ADVANTAGE", "UF_DESCRIPT_ADVANTAGE", "UF_ADVANTAGE_SORT"], "order" => ["UF_ADVANTAGE_SORT" => "ASC"], "filter" => []]);

    $componentsBlockId = 2;
    $componentsBlock = HighloadBlockTable::getById($componentsBlockId)->fetch();
    $componentsEntity = HighloadBlockTable::compileEntity($componentsBlock);
    $componentsEntityDataClass = $componentsEntity->getDataClass();
    $componentsData = $componentsEntityDataClass::getList(["select" => ["ID", "UF_TITLE_COMPONENTS","UF_DESCRIPT_COMPONENTS","UF_COMPONENTS_SORT"], "order" => ["UF_COMPONENTS_SORT" => "ASC"], "filter" => []]);

    $audienceBlockId = 3;
    $audienceBlock = HighloadBlockTable::getById($audienceBlockId)->fetch();
    $audienceEntity = HighloadBlockTable::compileEntity($audienceBlock);
    $audienceEntityDataClass = $audienceEntity->getDataClass();
    $audienceData = $audienceEntityDataClass::getList(["select" => ["ID", "UF_AGE_AUDIENCE","UF_AGE_DESCRIPTION","UF_AGE_SORT"], "order" => ["UF_AGE_SORT" => "ASC"], "filter" => []]);

    $faqBlockId = 4;
    $faqBlock = HighloadBlockTable::getById($faqBlockId)->fetch();
    $faqEntity = HighloadBlockTable::compileEntity($faqBlock);
    $faqEntityDataClass = $faqEntity->getDataClass();
    $faqData = $faqEntityDataClass::getList(["select" => ["ID","UF_FAQ_QUEST","UF_FAQ_ANSWER","UF_FAQ_SORT"], "order" => ["UF_FAQ_SORT" => "ASC"], "filter" => []]);

    $socBlockId = 5;
    $socBlock = HighloadBlockTable::getById($socBlockId)->fetch();
    $socEntity = HighloadBlockTable::compileEntity($socBlock);
    $socEntityDataClass = $socEntity->getDataClass();
    $socData = $socEntityDataClass::getList(["select" => ["ID","UF_SOC_ALT","UF_SOC_NAME","UF_SOC_SVG","UF_SOC_HREF","UF_SOC_SORT"], "order" => ["UF_SOC_SORT" => "ASC"], "filter" => []]);
}
?>

    <section class="hero page-section" id="product">
        <div class="wrap hero__wrap">
            <div class="hero__copy">
                <h1>Свобода движения</h1>
                <div class="hero__rule"></div>
                <p class="hero__desc">«Complex SW СУСТАВЫ» порошок для опорно-двигательного аппарата</p>
                <p class="hero__course hero__course--mobile">420г. / 30 порций<br />Месячный курс</p>
                <a class="btn btn--white js-open-modal" href="#">Купить в 1 клик</a>
            </div>
            <img class="hero__jar" src="<?=SITE_TEMPLATE_PATH?>/assets/img/банка_суставы_1-4.png" alt="Банка Complex SW СУСТАВЫ" />
            <p class="hero__course">420г. / 30 порций<br />Месячный курс</p>
            <div class="hero__bottom">
                <strong>1 порция = 17 обычных капсул</strong>
                <span>Комплекс, который питает суставы изнутри и способствует обновлению хрящевой ткани</span>
            </div>
        </div>
    </section>

    <section class="intro page-section">
        <div class="wrap">
            <h2>Комплекс для тех, кто хочет свободно двигаться и заботиться о своих суставах каждый день</h2>
            <div class="intro__grid">
                <img src="<?=SITE_TEMPLATE_PATH?>/assets/img/суставы_4_6.png" alt="Сустав с активными компонентами" />
                <div class="intro__text">
                    <h3>Комплекс для ежедневной нутритивной поддержки суставов и естественного обновления хрящевой ткани, помогающий сохранять подвижность и комфорт при активном образе жизни</h3>
                    <p>Это сбалансированный комплекс витаминов и микроэлементов, разработанный для ежедневного приема. Он обеспечивает питание суставов и стимулирует восстановление хряща, что дарит вам свободу движений без дискомфорта.</p>
                    <a class="btn btn--blue js-open-modal" href="#">Оставить заявку</a>
                </div>
            </div>
        </div>
    </section>

    <section class="benefits page-section">
        <div class="wrap benefits__wrap">
            <div class="benefits__lead">
                <h2>Представьте, что вы каждый день даете своим суставам «витамин бодрости», который помогает им оставаться гибкими и здоровыми.</h2>
                <p>Благодаря поддержке естественных процессов обновления тканей вы забываете о скованности и с легкостью наслаждаетесь любимым спортом или прогулками.</p>
            </div>
            <img class="benefits__jar" src="<?=SITE_TEMPLATE_PATH?>/assets/img/банка-суставы_1-6.png" alt="Банка Complex SW СУСТАВЫ" />
        </div>
        <?php if ($advData->getSelectedRowsCount() > 0) : ?>
            <div class="benefits__swiper_wrapper">
                <div class="benefits__swiper swiper" data-swiper="benefits">
                    <div class="benefits__track swiper-wrapper">
                        <?php while ($arItem = $advData->fetch()) :?>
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
    </section>

    <section class="slogan page-section">
        <div class="wrap slogan__wrap">
            <div class="slogan__jars">
                <img src="<?=SITE_TEMPLATE_PATH?>/assets/img/банка-суставы_1-6.png" alt="" />
                <img src="<?=SITE_TEMPLATE_PATH?>/assets/img/банка-суставы_1-6.png" alt="" />
            </div>
            <h2>Питаем. Восстанавливаем. Сохраняем подвижность.</h2>
            <p>БАД «Complex SW СУСТАВЫ» от Оптисалт решает три главные задачи здоровья суставов</p>
            <a class="btn btn--blue js-open-modal" href="#">Оставить заявку</a>
        </div>
    </section>

    <?php if ($componentsData->getSelectedRowsCount() > 0) : ?>
        <section class="composition page-section" id="composition">
            <div class="wrap composition__card">
                <img class="composition__image" src="<?=SITE_TEMPLATE_PATH?>/assets/img/Frame_1069.png" alt="Мерная ложка с порошком" />
                <div class="composition__body">
                    <h2>«Complex SW СУСТАВЫ» — комплекс <span>из 9 активных компонентов</span></h2>
                    <div class="ingredients">
                        <?php while ($componentsItem = $componentsData->fetch()) :?>
                            <div><h3><?=htmlspecialcharsbx($componentsItem["UF_TITLE_COMPONENTS"])?></h3><p><?=htmlspecialcharsbx($componentsItem["UF_DESCRIPT_COMPONENTS"])?></p></div>
                        <?php endwhile;?>
                    </div>
                    <a class="btn btn--blue js-open-modal" href="#">Купить в 1 клик</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($audienceData->getSelectedRowsCount() > 0) : ?>
        <section class="audience page-section" id="audience">
            <div class="wrap audience__wrap">
                <h2>Подходит для всех, кто заботиться о своем здоровье и думает о своем будущем заранее.</h2>
                <div class="audience__swiper swiper" data-swiper="audience">
                    <div class="swiper-wrapper">
                        <?php while ($audienceItem = $audienceData->fetch()) :?>
                            <article class="audience-card swiper-slide"><h3><?=htmlspecialcharsbx($audienceItem["UF_AGE_AUDIENCE"])?></h3><p><?=htmlspecialcharsbx($audienceItem["UF_AGE_DESCRIPTION"])?></p></article>
                        <?php endwhile;?>
                    </div>
                </div>
                <button class="audience-nav audience-prev" type="button" aria-label="Предыдущий слайд"></button>
                <button class="audience-nav audience-next" type="button" aria-label="Следующий слайд"></button>
            </div>
        </section>
    <?php endif; ?>

    <section class="compare page-section">
        <div class="wrap">
            <h2>Сравнение с другими продуктами</h2>
            <div class="compare__grid">
                <div class="compare__text">
                    <p>«Complex SW СУСТАВЫ» — это комплексная добавка, сочетающая высокие дозировки глюкозамина и хондроитина с противовоспалительной босвеллией и полным набором витаминов для защиты соединительной ткани.</p>
                    <p>В отличие от многих стандартных средств, он предлагает законченную систему «все в одной порции».</p>
                    <p>Ключевым преимуществом является наличие клинически значимых дозировок (например, 1250 мг глюкозамина), тогда как многие на рынке используют уменьшенные дозировки ради экономии.</p>
                </div>
                <picture class="compare__jar">
                    <source srcset="<?=SITE_TEMPLATE_PATH?>/assets/img/банка-суставы-1-3.png" media="(max-width: 1440px)" type="image/png"/>
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/img/image_27.png" alt="Complex SW СУСТАВЫ" />
                </picture>
                <article class="compare__fact first"><img src="<?=SITE_TEMPLATE_PATH?>/assets/img/boxicons.svg" alt="" /><h3>1 порция = 17 обычных капсул</h3><p>Доза в 3 раза выше конкурентов. Достаточно одной порции в day</p></article>
                <article class="compare__fact two"><img src="<?=SITE_TEMPLATE_PATH?>/assets/img/boxicons.svg" alt="" /><h3>Курс на 1 месяц</h3><p>30 порций = 130₽ в день</p><a class="btn btn--blue js-open-modal" href="#">Купить в 1 клик</a></article>
            </div>
        </div>
    </section>

    <section class="price page-section" id="price">
        <div class="wrap price__grid">
            <article class="buy">
                <h2>«Complex SW СУСТАВЫ»<br />для опорно-двигательного аппарата</h2>
                <img src="<?=SITE_TEMPLATE_PATH?>/assets/img/банка_суставы-1-3.png" alt="Банка Complex SW СУСТАВЫ" />
                <strong>3 900 ₽</strong>
                <span>420г. / 30 порций</span>
                <a class="btn btn--white js-open-modal" href="#">Купить в 1 клик</a>
            </article>
            <article class="usage">
                <h2>Инструкция и рекомендации по применению</h2>
                <img src="<?=SITE_TEMPLATE_PATH?>/assets/img/usage.png" alt="Банка, стакан воды и мерная ложка" />
                <p>1 ложка в день<br />Растворить в 200 мл воды<br />Принимать утром</p>
            </article>
        </div>
    </section>

    <?php if ($faqData->getSelectedRowsCount() > 0) : ?>
        <section class="faq page-section" id="questions">
            <div class="wrap faq__wrap">

                    <?php while ($faqItem = $faqData->fetch()) :?>
                        <details>
                            <summary><?=htmlspecialcharsbx($faqItem["UF_FAQ_QUEST"])?></summary>
                            <p><?=htmlspecialcharsbx($faqItem["UF_FAQ_ANSWER"])?></p>
                        </details>
                    <?php endwhile;?>

            </div>
        </section>
    <?php endif; ?>

    <section class="contact page-section">
        <div class="wrap contact__card">
            <h2>Остались вопросы? Напишите нам</h2>
            <div>
                <p class="contact__label">Эл. почта</p>
                <a class="contact__email" href="mailto:info@test.ru">info@test.ru</a>
            <?php if ($socData->getSelectedRowsCount() > 0) : ?>
                <p class="contact__label">Мессенджеры</p>
                <div class="socials">
                    <?php while ($socItem = $socData->fetch()) :?>
                        <a href="<?=htmlspecialcharsbx($socItem["UF_SOC_HREF"])?>" aria-label="<?=htmlspecialcharsbx($socItem["UF_SOC_NAME"])?>">
                            <img src="<?=CFile::GetPath($socItem["UF_SOC_SVG"])?>" alt="<?=htmlspecialcharsbx($socItem["UF_SOC_ALT"])?>" />
                            <span class="sr-only"><?=htmlspecialcharsbx($socItem["UF_SOC_NAME"])?></span>
                        </a>
                    <?php endwhile;?>
                </div>
            <?php endif; ?>
            </div>
            <?php include_once $_SERVER['DOCUMENT_ROOT'].'/include/forms/more_questions_form.php'?>
        </div>
    </section>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>