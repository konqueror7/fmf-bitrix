# Пояснения к содержимому проекта

Лендинг с формой "Остались вопросы? Напишите нам" (отправка контактных данных для консультации посетителя)

Разработка  велась на локальной установке демо-версии 1С-Битрикс: Управление сайтом — Стандарт.

/fmf/index.php - 
страница лендинга

/local/templates/fmf/ -
файлы шаблона страницы лендинга.

/more-questions-form-taste/index.php -
тестовая страница с формой "Остались вопросы? Напишите нам" с валидацией и отправкой, реализованной через ajax-запрос 

/include/forms/more_questions_form.php -
Форма "Остались вопросы? Напишите нам" на страницах /fmf/index.php и /more-questions-form-taste/index.php

/include/forms/ajax/ajax.php - 
файл запроса для валидации, отправки и регистрации email-сообщения из формы "Остались вопросы? Напишите нам" в админке сайта Bitrix путем запуска события методом Event::send()

/taste/index.php - 
тестовая страница с формой "Остались вопросы", реализованной через компонент bitrix:form.result.new

/local/templates/fmf/components/bitrix/form.result.new/more_questions - 
шаблон компонента формы на странице /taste/index.php

/taste_feedback/index.php -
тестовая страница с формой "Остались вопросы", реализованной через компонент bitrix:main.feedback

/local/templates/fmf/components/bitrix/main.feedback/more_questions_feedback -
шаблон компонента формы  на странице /taste_feedback/index.php


