<!-- ЭКРАН ЧАТА -->
<div class="onlinechat-container">

    <div class="onlinechat-container-auth loginScreen">
        <div class="onlinechat-container-auth-inner">
            <h2 style="margin-bottom: 15px;">Войти в чат</h2>
            <form class="onlinechat-container-loginForm">
                <input type="text" name="username" id="usernameInput" class="login-input" placeholder="Ваш никнейм..." required
                       autocomplete="off" maxlength="20">
                <input type="text" name="email" class="onlinechat-input-email" placeholder="Ваш email" autocomplete="off">
                <button type="submit" class="login-btn">Войти</button>
                <button type="button" class="login-btn login-btn-back">Назад</button>
            </form>
        </div>
    </div>

    <div class="onlinechat-header">Чат</div>
    <div class="onlinechat-messages">


    </div>

    <div class="onlinechat-regForm">
        <button type="button" class="onlinechat-submit">
            Войти
        </button>
    </div>

    <div class="onlinechat-form-block">
        <form class="onlinechat-form">
            <input type="text" class="onlinechat-input" id="onlinechat-input" placeholder="Напишите сообщение..."
                   required
                   autocomplete="off">
            <button type="submit" class="onlinechat-submit">
                <svg viewBox="0 0 24 24">
                    <path d="M2,21L23,12L2,3V10L17,12L2,14V21Z"/>
                </svg>
            </button>
        </form>
    </div>

</div>