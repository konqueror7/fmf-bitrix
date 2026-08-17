<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("");
?>
    <section class="contact page-section">
        <div class="wrap contact__card">
            <div>
                <h2>Остались вопросы? Напишите нам</h2>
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
	"bitrix:main.feedback", 
	"more_questions_feedback", 
	[
		"USE_CAPTCHA" => "N",
		"OK_TEXT" => "Спасибо, ваше сообщение принято.",
		"EMAIL_TO" => "admin@admin.ad",
		"AJAX_MODE" => "Y",
		"REQUIRED_FIELDS" => [
			0 => "USER_NAME",
			1 => "USER_PHONE",
			2 => "USER_EMAIL",
			3 => "USER_IAGREE",
		],
		"EVENT_MESSAGE_ID" => [
			0 => "45",
		]
	],
	false
);?>
        </div>
    </section>

<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>