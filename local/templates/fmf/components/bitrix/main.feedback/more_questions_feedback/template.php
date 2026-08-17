<?
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();
/**
 * Bitrix vars
 *
 * @var array $arParams
 * @var array $arResult
 * @var CBitrixComponentTemplate $this
 * @global CMain $APPLICATION
 * @global CUser $USER
 */
?>
<div class="mfeedback">
<?php if(!empty($arResult["ERROR_MESSAGE"]))
{
	foreach($arResult["ERROR_MESSAGE"] as $v)
		ShowError($v);
}
if(!empty($arResult["OK_MESSAGE"]))
{
	?><div class="mf-ok-text"><?=$arResult["OK_MESSAGE"]?></div><?
}
?>

<form class="contact-form" action="<?=POST_FORM_ACTION_URI?>" method="POST">
<?=bitrix_sessid_post()?>
	<label for="name">
        <?=GetMessage("MFT_NAME_MQF")?><?if(empty($arParams["REQUIRED_FIELDS"]) || in_array("USER_NAME", $arParams["REQUIRED_FIELDS"])):?><span class="mf-req">*</span><?endif?>
		<input type="text" name="USER_NAME" id="name" placeholder="Как к вам обращаться" value="">
	</label>
	<label for="phone">
        <?=GetMessage("MFT_PHONE_MQF")?><?if(empty($arParams["REQUIRED_FIELDS"]) || in_array("USER_PHONE", $arParams["REQUIRED_FIELDS"])):?><span class="mf-req">*</span><?endif?>
		<input type="text" name="USER_PHONE" value="" id="phone" placeholder="+7 (___) ___-__-__">
	</label>
	<label for="email">
        <?=GetMessage("MFT_EMAIL_MQF")?><?if(empty($arParams["REQUIRED_FIELDS"]) || in_array("USER_EMAIL", $arParams["REQUIRED_FIELDS"])):?><span class="mf-req">*</span><?endif?>
		<input type="text" name="USER_EMAIL" id="email" placeholder="Ваша эл.почта" value="">
	</label>
    <label class="agreement" for="iagree">
        <input type="checkbox" name="USER_IAGREE" id="iagree" value="4">
        Я даю свое согласие на обработку персональных данных
    </label>
	<?php if($arParams["USE_CAPTCHA"] == "Y"):?>
	<div class="mf-captcha">
		<div class="mf-text"><?=GetMessage("MFT_CAPTCHA")?></div>
		<input type="hidden" name="captcha_sid" value="<?=$arResult["capCode"]?>">
		<img src="/bitrix/tools/captcha.php?captcha_sid=<?=$arResult["capCode"]?>" width="180" height="40" alt="CAPTCHA">
		<div class="mf-text"><?=GetMessage("MFT_CAPTCHA_CODE")?><span class="mf-req">*</span></div>
		<input type="text" name="captcha_word" size="30" maxlength="50" value="">
	</div>
	<?php endif;?>
	<input type="hidden" name="PARAMS_HASH" value="<?=$arResult["PARAMS_HASH"]?>">
    <button class="btn btn--blue" type="submit" name="submit" value="<?=GetMessage("MFT_SUBMIT_MQF")?>"><?=GetMessage("MFT_SUBMIT_MQF")?></button>
</form>
</div>
