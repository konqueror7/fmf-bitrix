<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

</main>

<footer class="footer">
    <div class="copyright"><p>© 2026, Оптисалт</p><p>Все права защищены</p></div>
    <div class="footer-logo-disclaimer">
    <img class="logo-bottom" src="<?=SITE_TEMPLATE_PATH?>/assets/img/logo-bottom.svg" alt="FMF" />
    <p class="disclaimer">БАД. Не является лекарственным средством. Требуется консультация специалиста</p>
    </div>
    <nav class="confidence"><a href="#">Оферта</a><a href="#">Политика конфиденциальности</a></nav>
</footer>

<div class="modal" aria-hidden="true">
    <div class="modal__overlay" data-close-modal></div>
    <form class="modal__form" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <button class="modal__close" type="button" aria-label="Закрыть форму" data-close-modal></button>
        <h2 id="modal-title">Отправить заявку</h2>
        <label>Телефон<input type="tel" name="modal-phone" placeholder="+7 (___) ___-__-__" required /></label>
        <button class="btn btn--blue" type="submit">Отправить</button>
        <p class="modal-status" role="status" aria-live="polite"></p>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
<script src="<?=SITE_TEMPLATE_PATH?>/assets/js/script.js"></script>
</body>
</html>