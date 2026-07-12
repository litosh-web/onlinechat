const $messagesContainer = $('.onlinechat-messages');

var onlineChat = {
    config: {},
    initialize: function (config) {

        $('.onlinechat-header').css('background', config.color);
        $('.onlinechat-form-block button, .onlinechat-container .onlinechat-regForm button').css('background', config.color);
        $('.onlinechat-container-loginForm button').css('background', config.color);

        this.config = config;
    },
    initChat: function () {
        if (onlineChat.config.auth) {

            $('.onlinechat-container .loginScreen').hide();
            $('.onlinechat-container').css('display', 'flex');
            $('.onlinechat-container .onlinechat-header').text(`Чат (Вы: ${onlineChat.config.username})`);
            $('.onlinechat-container .onlinechat-regForm').hide();
            $('.onlinechat-form-block').show();
        }

        loadMessages(); // Быстро обновляем чат
    }
}

// Ожидаем полную загрузку DOM дерева
$(document).ready(function () {
    onlineChat.initChat();
    setInterval(loadMessages, Number(onlineChat.config.delay) * 1000);

    moment.locale('ru');

    $('.onlinechat-container .login-btn-back').on('click', function () {
        $('.onlinechat-container-auth').hide();
    })

    $('.onlinechat-container .onlinechat-regForm button').on('click', function () {
        $('.onlinechat-container-auth').show();
    })

    // Обработка отправки формы логина
    $('.onlinechat-container-loginForm').on('submit', function (event) {
        event.preventDefault();
        let data = $('.onlinechat-container-loginForm').serializeArray();
        data.push({name: 'action', value: 'messages/auth'});

        var formObject = data.reduce(function (obj, item) {
            obj[item.name] = item.value;
            return obj;
        }, {});

        if (formObject.username) {

            $.ajax({
                url: onlineChat.config.actionUrl,
                type: 'POST',
                data: data,
                success: function (data) {
                    console.log(formObject.username);
                    onlineChat.config.auth = true;
                    onlineChat.config.username = formObject.username;
                    onlineChat.initChat();
                },
                error: function (xhr, status, error) {
                    console.error('Ошибка отправки сообщения:', error);
                }
            });


        }

    });

    // Обработка отправки нового сообщения
    $('.onlinechat-form').on('submit', function (event) {
        event.preventDefault();
        const $input = $('#onlinechat-input');
        const text = $.trim($input.val());

        if (!text) return;

        $input.val(''); // Сразу очищаем поле ввода

        // AJAX POST-запрос с отправкой JSON строки на PHP
        $.ajax({
            url: onlineChat.config.actionUrl,
            type: 'POST',
            data: {
                action: 'messages/create',
                username: onlineChat.config.username,
                message: text
            },
            success: function (data) {
                loadMessages(); // Быстро обновляем чат
            },
            error: function (xhr, status, error) {
                console.error('Ошибка отправки сообщения:', error);
            }
        });
    });

});

// Функция загрузки списка сообщений (GET-запрос)
function loadMessages() {

    $.ajax({
        url: onlineChat.config.actionUrl,
        type: 'POST',
        data: {
            action: 'messages/getlist',
        },
        success: function (data) {

            var messages = data.results;
            var myNickname = 'test';

            // Проверка: прокручен ли скролл до самого низа перед обновлением
            const container = $messagesContainer[0];
            const isScrolledToBottom = container.scrollHeight - container.clientHeight <= container.scrollTop + 50;

            $messagesContainer.empty(); // Полностью очищаем контейнер с помощью jQuery

            // Перебираем полученный массив данных
            $.each(messages, function (index, msg) {
                const messageClass = (msg.lighting === true) ? 'message outgoing' : 'message incoming';
                // Создаем объект даты
                const date = moment(msg.time * 1000).fromNow();

                // Создаем структуру и безопасно экранируем текст через .text(), защищаясь от XSS
                const $msgElement = $('<div>', {class: messageClass});
                const $meta = $('<span>', {class: 'username', text: `${msg.username} [${date}]`});
                const $text = $('<span>', {class: 'text', text: msg.message});

                $msgElement.append($meta).append($text);
                $messagesContainer.append($msgElement);
            });

            // Возвращаем скролл вниз, если пользователь не читал историю сверху
            if (isScrolledToBottom) {
                container.scrollTop = container.scrollHeight;
            }
        },
        error: function (xhr, status, error) {
            console.error('Ошибка загрузки истории чата:', error);
        }
    });

}