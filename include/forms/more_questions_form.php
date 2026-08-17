<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/* Инструкция ниже необходима для принудительной загрузки ядра BX,
 *иначе появляется ошибка при отправке сообщения от анонимного пользователя
 * "Uncaught ReferenceError: BX is not defined"
 * */
\Bitrix\Main\UI\Extension::load("main.core");

if (LANGUAGE_ID == 'en') {
    $arFormLangVars['TITLE'] = 'Feedback';
    $arFormLangVars['AGREE'] = '*Consent to the processing of personal data!';
    $arFormLangVars['SEND'] = 'Send';
    $arFormLangVars['NAME_PLACEHOLDER'] = 'Name';
    $arFormLangVars['PHONE_PLACEHOLDER'] = '+7(___)___-__-__';
} else if(LANGUAGE_ID == 'ru') {
    $arFormLangVars['AGREE'] = 'Я даю свое согласие на обработку персональных данных';
    $arFormLangVars['SEND'] = 'Отправить заявку';
    $arFormLangVars['NAME_LABEL'] = 'Имя';
    $arFormLangVars['NAME_PLACEHOLDER'] = 'Как к вам обращаться';
    $arFormLangVars['PHONE_LABEL'] = 'Телефон';
    $arFormLangVars['PHONE_PLACEHOLDER'] = '+7(___)___-__-__';
    $arFormLangVars['EMAIL_LABEL'] = 'Эл. почта';
    $arFormLangVars['EMAIL_PLACEHOLDER'] = 'Ваша эл.почта';
}
?>


<form method="post" class="contact-form" name="contact-form">
    <?php echo bitrix_sessid_post(); ?>

    <div class="error-msg"></div>

    <label for="name">
        <?=$arFormLangVars['NAME_LABEL']; ?> *:
        <input type="text" name="NAME" id="name" placeholder="<?php echo $arFormLangVars['NAME_PLACEHOLDER']; ?>" required/>
    </label>

    <label for="phone">
        <?=$arFormLangVars['PHONE_LABEL']; ?> *:
        <input type="text" name="PHONE" id="phone" placeholder="<?php echo $arFormLangVars['PHONE_PLACEHOLDER']; ?>" required/>
    </label>

    <label for="email">
        <?=$arFormLangVars['EMAIL_LABEL']; ?> *:
        <input type="email" name="EMAIL" id="email" placeholder="<?php echo $arFormLangVars['EMAIL_PLACEHOLDER']; ?>" required/>
    </label>

    <label class="agreement" for="iagree">
        <input type="checkbox" name="IAGREE" id="iagree" value="Y" required>
        <?php echo $arFormLangVars['AGREE']; ?>
    </label>
    <input type="hidden" name="PARAMS_HASH" value="<?php echo getUserSessionHash(); ?>">
    <button class="btn btn--blue" type="submit" name="submit" value="<?php echo $arFormLangVars['SEND']; ?>">
        <?php echo $arFormLangVars['SEND']; ?>
    </button>
    <p class="form-status" role="status" aria-live="polite"></p>
</form>