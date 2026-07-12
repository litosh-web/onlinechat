Ext.onReady(function () {

    const $messagesContainer = $('.onlinechat-messages tbody');
    const next = $('#onlinechat-messages-block .next');
    const back = $('#onlinechat-messages-block .back');
    const limit = 10;
    var offset = 0;
    var total = 0;

    var onlineChatMgr = {
        messages: {
            update: function (start = 0) {

                $.ajax({
                    url: '/assets/components/onlinechat/connector.php',
                    type: 'POST',
                    data: {
                        action: 'messages/getlist',
                        start: start,
                        HTTP_MODAUTH: MODx.siteId
                    },
                    success: function (data) {

                        const container = $messagesContainer[0];
                        const messages = data.results;
                        total = data.total;

                        $('#onlinechat-total').text(total);

                        $messagesContainer.empty(); // Полностью очищаем контейнер с помощью jQuery

                        // Перебираем полученный массив данных
                        $.each(messages, function (index, msg) {
                            // Создаем объект даты
                            //const date = moment(msg.time * 1000).fromNow();

                            // Создаем структуру и безопасно экранируем текст через .text(), защищаясь от XSS
                            // <tr>
                            //     <th scope="row">1</th>
                            //     <td>Mark</td>
                            //     <td>Otto</td>
                            //     <td>Удалить</td>
                            // </tr>

                            const $trElement = $(`<tr data-id="${msg.id}">`);
                            const $thElement = $('<th>', {text: offset + index + 1});
                            const $tdElement = $('<td>', {text: msg.username});
                            const $tdElement2 = $('<td>', {text: msg.message});
                            const $tdElement3 = $('<td>', {html: '<span class="onlinechat-remove">Удалить</span>'});

                            const $tdAll = $($tdElement).add($tdElement2).add($tdElement3);
                            //console.log($tdAll);

                            $trElement.append($thElement).append($tdAll);
                            $messagesContainer.append($trElement);
                        });

                    },
                    error: function (xhr, status, error) {
                        //console.error('Ошибка отправки сообщения:', error);
                    }
                });

            }
        }
    }

    $('body').on('click', '.onlinechat-remove', function (e) {
        let dataid = $(e.target).parents('tr').attr('data-id');

        var result = confirm("Вы уверены, что хотите удалить этот элемент?");

        if (result) {

            $.ajax({
                    url: '/assets/components/onlinechat/connector.php',
                    type: 'POST',
                    data: {
                        action: 'messages/remove',
                        id: dataid,
                        HTTP_MODAUTH: MODx.siteId
                    },
                    success: function (data) {

                        onlineChatMgr.messages.update(offset);

                    },
                    error: function (xhr, status, error) {
                        //console.error('Ошибка отправки сообщения:', error);
                    }
                });

        }
    });

    $(next).on('click', function () {

        offset = offset + limit;
        if ($(back).hasClass('disabled')) {
            $(back).removeClass('disabled');
        }

        onlineChatMgr.messages.update(offset);
        console.log(total);
        console.log(offset);
        if (total <= offset + limit) {
            $(next).addClass('disabled');
        }

    })

    $(back).on('click', function () {
        console.log(offset);

        offset = offset - limit;
        if ($(next).hasClass('disabled')) {
            $(next).removeClass('disabled');
        }
        onlineChatMgr.messages.update(offset);

        if (offset <= 0) {
            $(back).addClass('disabled');
        }

    })

    onlineChatMgr.messages.update();
});