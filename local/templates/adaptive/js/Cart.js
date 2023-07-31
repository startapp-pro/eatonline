class Cart {

    total = 0;
    place = '';
    items = new Map();

    constructor() {
        this.items = this.loadCart();
        this.init();
        this.outputData();
    }

    init() {
        this.items = this.getItems();
        this.total = this.getTotal();
    }

    addToCart(itemID, price, quantity) {
        if (!this.checkItem(itemID)) {
            let item = this.getItem(itemID);
            quantity += item.quantity;
        }
        this.items.set(itemID, {quantity, price});
        this.saveCart();
    }

    reduceItemQuantity(itemID) {
        let item = this.items.get(itemID);
        item.quantity--;
        if (item.quantity < 1) {
            this.deleteItem(itemID);
        } else {
            console.log(item);
        }
        //this.items.set(itemID, {item.quantity, item.price});
    }

    deleteItem(itemID) {
        this.items.delete(itemID);
    }

    getItem(itemID) {
        return this.items.get(itemID);
    }

    checkItem(itemID) {
        return this.items.has(itemID);
    }

    saveCart() {
        localStorage.setItem('items', JSON.stringify(this.items));
        this.calculateTotal();
        localStorage.setItem('total', JSON.stringify(this.total));
    }

    getItems() {
        return localStorage.getItem('items');
    }

    getTotal() {
        return localStorage.getItem('total');
    }

    clearCart() {
        this.sendRequest({action: 'cleanCart'})
    }

    outputData() {

    }

    loadCart() {
        return this.sendRequest(
            {action: 'getCart'}
        )
    }

    calculateTotal() {
        let sum = 0;
        this.items.forEach(function(item, key){
            sum += item[key].price;
        });
        this.total = sum;
    }

    sendRequest(data) {
        $.ajax({
            url: 'http://eatonline.local/ajax/cart.php',
            method: 'post',
            dataType: 'json',
            data: data,
            success: function(response){
                return response
            }
        });
    }
}