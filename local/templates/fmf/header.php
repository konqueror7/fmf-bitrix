<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?$APPLICATION->ShowHead();?>
    <title>Complex SW СУСТАВЫ</title>
    <link rel="stylesheet" href="<?=SITE_TEMPLATE_PATH?>/template_styles.css" />
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"> -->
</head>
<body>
<div id="panel"><?php $APPLICATION->ShowPanel();?></div>
<header class="header">
    <button class="burger" type="button" aria-label="Открыть меню" aria-expanded="false"><span></span><span></span></button>
    <a class="logo" href="/" aria-label="FMF"><img src="<?=SITE_TEMPLATE_PATH?>/assets/img/logo-top.svg" alt="FMF" /></a>
    <nav class="nav" aria-label="Навигация">
        <a href="#product">О продукте</a>
        <a href="#composition">Состав</a>
        <a href="#audience">Для кого</a>
        <a href="#price">Цена</a>
        <a href="#questions">Вопросы</a>
    </nav>
    <!-- <div class="btn-wrapper btn--white"> -->
    <a class="header__request btn btn--white js-open-modal" href="#">Оставить заявку</a>
    <button class="cart js-open-modal" type="button" aria-label="Открыть форму заявки"></button>
    <!-- </div> -->
</header>

<main>