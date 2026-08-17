<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
CJSCore::Init();
?>

<?php if ($arResult["isFormNote"] === "Y"): ?>
    Спасибо, ваша заявка принята!
<?php else: ?>
    <?php $arResult["FORM_HEADER"] = substr_replace($arResult["FORM_HEADER"], ' class="contact-form" ', 5, 0);?>
    <?=$arResult["FORM_HEADER"]?>
    <p class="form-status" role="status" aria-live="polite"></p>
    <div class="error-msg"></div>
    <input type="hidden" name="web_form_submit" value="Y">

    <?php if ($arResult["isFormErrors"] === "Y"): ?>
        <div class="errors">
            <?=$arResult["FORM_ERRORS_TEXT"]?>
        </div>
    <?php endif; ?>

    <label for="name">
        <?= $arResult["QUESTIONS"]['NAME']['CAPTION'] ?>
        <?= ($arResult["QUESTIONS"]['NAME']['REQUIRED'] === 'Y' ? ' *' : '') ?>:
        <?= $arResult["QUESTIONS"]['NAME']['HTML_CODE'] ?>
    </label>

    <label for="phone">
        <?= $arResult["QUESTIONS"]['PHONE']['CAPTION'] ?>
        <?= ($arResult["QUESTIONS"]['PHONE']['REQUIRED'] === 'Y' ? ' *' : '') ?>:
        <?= $arResult["QUESTIONS"]['PHONE']['HTML_CODE'] ?>
    </label>
    <label for="email">
        <?= $arResult["QUESTIONS"]['EMAIL']['CAPTION'] ?>
        <?= ($arResult["QUESTIONS"]['EMAIL']['REQUIRED'] === 'Y' ? ' *' : '') ?>:
        <?= $arResult["QUESTIONS"]['EMAIL']['HTML_CODE'] ?>
    </label>
    <?php $arResult["QUESTIONS"]['IAGREE']['HTML_CODE'] = substr_replace($arResult["QUESTIONS"]['IAGREE']['HTML_CODE'], ' class="agreement" for="iagree" ', 6, 0);?>
<!--    <label class="agreement" for="iagree">-->
        <?= $arResult["QUESTIONS"]['IAGREE']['HTML_CODE'] ?>
<!--    </label>-->
    <button class="btn btn--blue" type="submit" value="<?=$arResult["arForm"]["BUTTON"]?>"><?=$arResult["arForm"]["BUTTON"]?></button>


    <?=$arResult["FORM_FOOTER"]?>
<!--    --><?php
//    echo '<pre style="color: #000000;">';
//    var_dump($arResult["FORM_HEADER"]);
//    echo '<pre>';
    ?>
<?php endif; ?>

<script>
     ajaxForm(document.getElementsByName('<?=$arResult['arForm']['SID']?>')[0], '<?=$templateFolder?>/ajax.php')
</script>