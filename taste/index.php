<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("");
?>
    <section class="contact page-section">
        <div class="wrap contact__card">
            <h2>Остались вопросы? Напишите нам</h2>
            <div>
                <p class="contact__label">Эл. почта</p>
                <a class="contact__email" href="mailto:info@test.ru">info@test.ru</a>
                <p class="contact__label">Мессенджеры</p>
                <div class="socials">
                    <a href="#" aria-label="Телеграм"><img src="<?=SITE_TEMPLATE_PATH?>/assets/img/tg.svg" alt="" /><span class="sr-only">Телеграм</span></a>
                    <a href="#" aria-label="Max"><img src="<?=SITE_TEMPLATE_PATH?>/assets/img/m.svg" alt="" /><span class="sr-only">Max</span></a>
                    <a href="#" aria-label="WhatsApp"><img src="<?=SITE_TEMPLATE_PATH?>/assets/img/wa.svg" alt="" /><span class="sr-only">WhatsApp</span></a>
                    <a href="#" aria-label="ВКонтакте"><img src="<?=SITE_TEMPLATE_PATH?>/assets/img/vk.svg" alt="" /><span class="sr-only">ВКонтакте</span></a>
                </div>
            </div>
            <?php $APPLICATION->IncludeComponent(
                "bitrix:form.result.new",
                "more_questions",
                [
                    "CACHE_TIME" => "3600",
                    "CACHE_TYPE" => "A",
                    "CHAIN_ITEM_LINK" => "",
                    "CHAIN_ITEM_TEXT" => "",
                    "EDIT_URL" => "",
                    "IGNORE_CUSTOM_TEMPLATE" => "N",
                    "LIST_URL" => "",
                    "SEF_MODE" => "N",
                    "SUCCESS_URL" => "",
                    "USE_EXTENDED_ERRORS" => "N",
                    "VARIABLE_ALIASES" => [
                        "RESULT_ID" => "RESULT_ID",
                        "WEB_FORM_ID" => "WEB_FORM_ID",
                    ],
                    "WEB_FORM_ID" => "1"
                ],
                false
            );?>
        </div>
    </section>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>