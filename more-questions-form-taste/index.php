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
            <?php include_once $_SERVER['DOCUMENT_ROOT'].'/include/forms/more_questions_form.php'?>
        </div>
    </section>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>