<div id="onlinechat-panel-home-div">
    <h2>onlineChat</h2>

    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home-tab-pane"
                    type="button" role="tab" aria-controls="home-tab-pane" aria-selected="true">Сообщения
            </button>
        </li>

    </ul>
    <div class="tab-content" id="onlinechat-messages-block">
        <div class="tab-pane fade show active" id="home-tab-pane" role="tabpanel" aria-labelledby="home-tab"
             tabindex="0">

            <table class="table table-striped onlinechat-messages">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Ник</th>
                    <th scope="col" class="th-message">Сообщение</th>
                    <th scope="col">Действие</th>
                </tr>
                </thead>
                <tbody>


                </tbody>
            </table>

            <div class="onlinechat-buttons row">
                <div class="col">Всего сообщений: <span id="onlinechat-total">0</span></div>
                <div class="col text-end">
                    <button type="button" class="btn btn-dark back disabled"><</button>
                    <button type="button" class="btn btn-dark next">></button>
                </div>

            </div>

        </div>

    </div>

</div>