
// Селектор +/-
$(document).ready(function() {

    let phoneMask = new Numbered('.js-customer-phone', {
        mask: '+7 (___) ___-__-__',
        numbered: '_',
        empty: '_'
    });

    //$(codeInput).mask("9999");
    let SMSCodeMask = new Numbered('.sms-popup input', {
        mask: '____',
        numbered: '_',
        empty: '_',
        placeholder: false
    });

    $('.js-min').click(function () {
        var $input = $(this).parent().find('input');
        var count = parseInt($input.val()) - 1;
        count = count < 1 ? 1 : count;
        $input.val(count);
        $input.change();
        return false;
    });

    $('.js-max').click(function () {
        var $input = $(this).parent().find('input');
        $input.val(parseInt($input.val()) + 1);
        $input.change();
        return false;
    });
});
