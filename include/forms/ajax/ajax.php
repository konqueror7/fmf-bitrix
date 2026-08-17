<?php
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_before.php';
use Bitrix\Main\Mail\Event;

if (check_bitrix_sessid() && $_REQUEST['PARAMS_HASH'] == getUserSessionHash()) {
    $errors = [];
    $success = false;

    if (isset($_REQUEST['NAME']) && !empty($_REQUEST['NAME']) && mb_strlen($_REQUEST['NAME']) > 3) {
        $success_name = true;
    } else {
        $success_name = false;
        $errors['NAME'] .= 'Имя должно содержать больше 3-х символов';
    }

    if (isset($_REQUEST["EMAIL"]) && !empty($_REQUEST["EMAIL"]) && filter_var($_REQUEST["EMAIL"], FILTER_VALIDATE_EMAIL)) {
        $success_email = true;
    } else {
        $success_email = false;
        $errors['EMAIL'] .= 'Неправильный email';
    }

    if (isset($_REQUEST["PHONE"]) && !empty($_REQUEST["PHONE"]) && preg_match('/^[0-9+\s()-]+$/',$_REQUEST["PHONE"])) {
        $success_phone = true;
    } else {
        $success_phone = false;
        $errors['PHONE']= 'В номере телефона есть запрещенные символы';
    }

    if (isset($_REQUEST["IAGREE"]) && $_REQUEST["IAGREE"]=='Y') {
        $success_iagree = true;
    } else {
        $success_iagree = false;
        $errors['IAGREE'] .= 'Дайте согласие на обработку персональных данных';
    }

    if ($success_name && $success_email && $success_phone && $success_iagree) {

        Event::send(array(
            "EVENT_NAME" => "FEEDBACK_FORM_MQF",
            "LID" => "s1",
            "C_FIELDS" => array(
                "EMAIL_FROM" => $_REQUEST['EMAIL'],
                "USER_NAME" => $_REQUEST['NAME'],
                "USER_PHONE" => $_REQUEST['PHONE'],
                "USER_IAGREE" => $_REQUEST['IAGREE'],
            ),
        ));

        echo json_encode(['success' => true,'message' => 'Спасибо, ваша заявка принята!', 'errors' => []]);
    } else {
        echo json_encode(['success' => false, 'errors' => $errors]);
    }

} else {
    echo json_encode(['success' => false, 'errors' => ['sessid' => 'Не верная сессия. Попробуйте обновить страницу']]);
}

// Файл ниже подключать обязательно, там закрытие соединения с базой данных
require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_after.php';