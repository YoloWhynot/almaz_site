<?php?>

<div class="modal" id="productModal">
    <div class="modal-overlay" id="modalOverlay"></div>
    <div class="modal-content">
        <button class="modal-close" id="modalClose" aria-label="Закрыть">✕</button>
        <div class="modal-header">
            <h2 class="modal-title" id="modalTitle">Добавить в корзину</h2>
        </div>
        <div class="modal-body">
            <form id="modalForm">
                <input type="hidden" id="modalProductId" name="product_id" value="">
                <input type="hidden" id="modalAction" name="action" value="add_to_cart">
                
                <div class="modal-product-info" id="modalProductInfo">
                    <div class="modal-product-name" id="modalProductName">Название товара</div>
                    <div class="modal-product-price" id="modalProductPrice">0₽ / тонна</div>
                </div>
                
                <div class="form-group">
                    <label for="quantity" class="form-label">Количество</label>
                    <div class="quantity-input">
                        <button type="button" class="qty-btn qty-minus" id="qtyMinus">-</button>
                        <input type="number" id="modalQuantity" name="quantity" value="1" min="1" max="1000" class="form-input qty-input">
                        <button type="button" class="qty-btn qty-plus" id="qtyPlus">+</button>
                    </div>
                </div>
                
                <div class="form-group" id="deliveryGroup">
                    <label for="deliveryDistance" class="form-label">Расстояние доставки (км)</label>
                    <input type="number" id="deliveryDistance" name="delivery_distance" value="10" min="0" max="500" class="form-input">
                </div>
                
                <div class="form-group" id="addressGroup" style="display: none;">
                    <label for="deliveryAddress" class="form-label">Адрес доставки</label>
                    <input type="text" id="deliveryAddress" name="delivery_address" class="form-input" placeholder="г. Якутск, ул. Строителей, 15">
                </div>
                
                <div class="modal-total">
                    <div class="total-row">
                        <span>Стоимость товара:</span>
                        <span id="modalSubtotal">0₽</span>
                    </div>
                    <div class="total-row">
                        <span>Доставка:</span>
                        <span id="modalDeliveryCost">0₽</span>
                    </div>
                    <div class="total-row total-final">
                        <span>Итого:</span>
                        <span id="modalTotal">0₽</span>
                    </div>
                </div>
                
                <div class="form-group" id="notesGroup">
                    <label for="notes" class="form-label">Комментарий к заказу</label>
                    <textarea id="notes" name="notes" class="form-input form-textarea" placeholder="Дополнительные пожелания..."></textarea>
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" id="modalCancel">Отмена</button>
                    <button type="submit" class="btn btn-primary" id="modalSubmit">Добавить в корзину</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal" id="alertModal">
    <div class="modal-overlay" id="alertModalOverlay"></div>
    <div class="modal-content modal-alert">
        <div class="alert-icon" id="alertIcon"></div>
        <h3 class="alert-title" id="alertTitle">Уведомление</h3>
        <p class="alert-message" id="alertMessage"></p>
        <button class="btn btn-primary" id="alertBtn">ОК</button>
    </div>
</div>