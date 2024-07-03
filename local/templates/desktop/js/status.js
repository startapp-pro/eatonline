document.addEventListener("DOMContentLoaded", function () {
    var chechButton = document.querySelector('.status-test button');
    var state = document.querySelector('.status-state');
    

    chechButton.addEventListener('click', function() {
        chechButton.classList.toggle('status-test__loading');
        var number = document.querySelector('.status-test input').value;

        var request = new XMLHttpRequest();
        request.open('POST', '/ajax/basket.php', true);
        request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        request.send('action=status&number=' + number);
        request.onreadystatechange = function () {
            if (request.readyState === 4 && request.status === 200) {
                console.log('response');
                console.log(request.responseText);
                var response = request.responseText;

                switch (response) {
                    case 'P':
                        state.innerHTML = '<span>Статус заказа: </span><span class="status-state__accepted">принят</span>';
                        break;
					case 'F':
                        state.innerHTML = '<span>Статус заказа: </span><span class="status-state__accepted">принят</span>';
                        break;
                    case 'N':
                        state.innerHTML = '<span>Статус заказа: </span><span class="status-state__Processed">обрабатывается</span>';
                        break;
                    case 'C':
                        state.innerHTML = '<span>Статус заказа: </span><span class="status-state__canceled">отменен</span>';
                        break;
                    default:
                        state.innerHTML = '<span>Заказ не найден</span>';
                        break;
                }
                chechButton.classList.toggle('status-test__loading');
            }
        }
    });
});