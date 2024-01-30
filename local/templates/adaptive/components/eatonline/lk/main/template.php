<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/**
 * @var $USER
 * @var $arResult
 */
$this->setFrameMode(true);
$this->addExternalJS(SITE_TEMPLATE_PATH . '/adaptive/components/bitrix/menu/mobile/script.js');
// $this->addExternalJS(SITE_TEMPLATE_PATH . '/components/bitrix/menu/mobile/script.js');
?>
<div class="div">
    <div class="div-2">
        <div class="div-3">
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/3efdde2a6183894be531b8e80c2abc273a5ccb2773b9d506d08c49070527fcd3?"
                    class="img"
            />
            <div class="div-4">
                <div class="div-5">
                    <img
                            loading="lazy"
                            src="https://cdn.builder.io/api/v1/image/assets/TEMP/3de9c3a786458aa1f7354dd286948cd0df7fa66d750216beb71e9f8f6bd76361?"
                            class="img-2"
                    />
                    <div class="div-6">Найти блюдо или ресторан</div>
                </div>
                <div class="div-7">Найти</div>
            </div>
        </div>
        <img
                loading="lazy"
                srcset="..."
                class="img-3"
        />
    </div>
    <img
            loading="lazy"
            src="https://cdn.builder.io/api/v1/image/assets/TEMP/9db28397cdbe67c920de944132666318e914fff0cac5a1e090b7db144ed32ff4?"
            class="img-4"
    />
    <div class="div-8">
        <div class="div-9">
            <div class="div-10">
                <img
                        loading="lazy"
                        srcset="..."
                        class="img-5"
                />
                <div class="div-11">Назад</div>
            </div>
            <div class="div-12">Выйти</div>
        </div>
        <div class="div-13">Мои рестораны</div>
        <div class="div-14">
            <div class="div-15">Базилик</div>
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/e5169fa928a625faba7229150fdcf0860be2db7b844270236da72e66a5348c9e?"
                    class="img-6"
            />
        </div>
        <div class="div-16">+ Добавить ресторан</div>
        <img
                loading="lazy"
                src="https://cdn.builder.io/api/v1/image/assets/TEMP/30997d2d75a34f7c9d18f7e9aa96e965f26791f6211bb54244b83574d84db4e3?"
                class="img-7"
        />
        <div class="div-17">
            <img
                    loading="lazy"
                    srcset="..."
                    class="img-8"
            />
            <div class="div-18">Написать в техподдержку</div>
        </div>
    </div>
    <div class="div-19">
        <div class="div-20">
            ©2012-2023, eatonline.ru •  Политика конфиденциальности •  Условия
            использования •  Публичная офрта
        </div>
        <div class="div-21">
            <div class="div-22">Показать больше</div>
            <img
                    loading="lazy"
                    src="https://cdn.builder.io/api/v1/image/assets/TEMP/5a098d999220bdd4a7475e8d061e1f8aeb3b1c8cccb8a8870ddac65f8dea166b?"
                    class="img-9"
            />
        </div>
    </div>
</div>
<style>
    .div {
        background-color: #f5f4f2;
        display: flex;
        flex-direction: column;
    }
    .div-2 {
        background-color: #fff;
        display: flex;
        width: 100%;
        justify-content: space-between;
        gap: 20px;
        padding: 19px 35px;
    }
    @media (max-width: 991px) {
        .div-2 {
            max-width: 100%;
            flex-wrap: wrap;
            padding: 0 20px;
        }
    }
    .div-3 {
        display: flex;
        justify-content: space-between;
        gap: 20px;
    }
    @media (max-width: 991px) {
        .div-3 {
            max-width: 100%;
            flex-wrap: wrap;
        }
    }
    .img {
        aspect-ratio: 1.56;
        object-fit: contain;
        object-position: center;
        width: 97px;
    }
    .div-4 {
        border-radius: 20px;
        border: 1px solid #f24c4c;
        background-color: #fff;
        display: flex;
        padding-left: 19px;
        justify-content: space-between;
        gap: 20px;
    }
    @media (max-width: 991px) {
        .div-4 {
            max-width: 100%;
            flex-wrap: wrap;
        }
    }
    .div-5 {
        display: flex;
        gap: 9px;
        margin: auto 0;
    }
    .img-2 {
        aspect-ratio: 1;
        object-fit: contain;
        object-position: center;
        width: 16px;
        stroke-width: 1.2px;
        stroke: #282828;
    }
    .div-6 {
        color: #21201f;
        letter-spacing: -0.32px;
        flex-grow: 1;
        white-space: nowrap;
        font: 400 16px Inter, sans-serif;
    }
    @media (max-width: 991px) {
        .div-6 {
            white-space: initial;
        }
    }
    .div-7 {
        color: #fff;
        letter-spacing: -0.36px;
        border-radius: 0px 20px 20px 0px;
        background-color: #f24c4c;
        justify-content: center;
        padding: 20px 35px;
        font: 400 18px Inter, sans-serif;
    }
    @media (max-width: 991px) {
        .div-7 {
            padding: 0 20px;
        }
    }
    .img-3 {
        aspect-ratio: 1;
        object-fit: contain;
        object-position: center;
        width: 62px;
    }
    .img-4 {
        object-fit: contain;
        object-position: center;
        width: 100%;
        stroke-width: 1px;
        stroke: #000;
    }
    @media (max-width: 991px) {
        .img-4 {
            max-width: 100%;
        }
    }
    .div-8 {
        align-self: center;
        display: flex;
        margin-top: 29px;
        width: 100%;
        max-width: 1480px;
        flex-direction: column;
        padding: 0 20px;
    }
    @media (max-width: 991px) {
        .div-8 {
            max-width: 100%;
        }
    }
    .div-9 {
        display: flex;
        width: 100%;
        justify-content: space-between;
        gap: 20px;
    }
    @media (max-width: 991px) {
        .div-9 {
            max-width: 100%;
            flex-wrap: wrap;
        }
    }
    .div-10 {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }
    .img-5 {
        aspect-ratio: 1;
        object-fit: contain;
        object-position: center;
        width: 40px;
        border-radius: 50%;
    }
    .div-11 {
        color: #21201f;
        margin: auto 0;
        font: 400 14px Inter, sans-serif;
    }
    .div-12 {
        color: #f24c4c;
        text-align: right;
        margin: auto 0;
        font: 400 14px Inter, sans-serif;
    }
    .div-13 {
        color: #21201f;
        letter-spacing: -0.72px;
        align-self: start;
        white-space: nowrap;
        margin: 24px 0 0 355px;
        font: 700 36px Inter, sans-serif;
    }
    @media (max-width: 991px) {
        .div-13 {
            margin-left: 10px;
            white-space: initial;
        }
    }
    .div-14 {
        border-radius: 20px;
        background-color: #fff;
        align-self: center;
        display: flex;
        margin-top: 23px;
        width: 730px;
        max-width: 100%;
        justify-content: space-between;
        gap: 20px;
        padding: 29px 28px;
    }
    @media (max-width: 991px) {
        .div-14 {
            flex-wrap: wrap;
            padding: 0 20px;
        }
    }
    .div-15 {
        color: #21201f;
        letter-spacing: -0.32px;
        font: 400 16px/150% Inter, sans-serif;
    }
    .img-6 {
        aspect-ratio: 0.5;
        object-fit: contain;
        object-position: center;
        width: 6px;
        stroke-width: 1px;
        stroke: #21201f;
    }
    .div-16 {
        color: #f24c4c;
        letter-spacing: -0.28px;
        align-self: start;
        white-space: nowrap;
        margin: 30px 0 0 355px;
        font: 400 14px/171% Inter, sans-serif;
    }
    @media (max-width: 991px) {
        .div-16 {
            margin-left: 10px;
            white-space: initial;
        }
    }
    .img-7 {
        object-fit: contain;
        object-position: center;
        width: 730px;
        stroke-width: 1px;
        stroke: #000;
        align-self: center;
        margin-top: 357px;
        max-width: 100%;
    }
    @media (max-width: 991px) {
        .img-7 {
            margin-top: 40px;
        }
    }
    .div-17 {
        align-self: start;
        display: flex;
        gap: 20px;
        margin: 19px 0 0 355px;
    }
    @media (max-width: 991px) {
        .div-17 {
            margin-left: 10px;
        }
    }
    .img-8 {
        aspect-ratio: 1;
        object-fit: contain;
        object-position: center;
        width: 60px;
        border-radius: 50%;
    }
    .div-18 {
        color: #21201f;
        letter-spacing: -0.32px;
        flex-grow: 1;
        white-space: nowrap;
        margin: auto 0;
        font: 400 16px/150% Inter, sans-serif;
    }
    @media (max-width: 991px) {
        .div-18 {
            white-space: initial;
        }
    }
    .div-19 {
        background-color: #fff;
        display: flex;
        margin-top: 20px;
        width: 100%;
        justify-content: space-between;
        gap: 20px;
        padding: 16px 80px;
    }
    @media (max-width: 991px) {
        .div-19 {
            max-width: 100%;
            flex-wrap: wrap;
            padding: 0 20px;
        }
    }
    .div-20 {
        color: #1a181f;
        flex-grow: 1;
        flex-basis: auto;
        font: 400 14px Inter, sans-serif;
    }
    @media (max-width: 991px) {
        .div-20 {
            max-width: 100%;
        }
    }
    .div-21 {
        align-self: start;
        display: flex;
        gap: 10px;
    }
    .div-22 {
        color: #1a181f;
        text-align: right;
        flex-grow: 1;
        white-space: nowrap;
        font: 500 14px Manrope, sans-serif;
    }
    @media (max-width: 991px) {
        .div-22 {
            white-space: initial;
        }
    }
    .img-9 {
        aspect-ratio: 1.59;
        object-fit: contain;
        object-position: center;
        width: 8px;
        stroke-width: 1.4px;
        stroke: #1a181f;
        margin: auto 0;
    }
</style>