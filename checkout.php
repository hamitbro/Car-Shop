<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style2.css">
    <title>Завершение Покупки | Cars Shop</title>
</head>
<body>

<header class="main-header">
    <h1><span class="logo-color">Cars</span> Shop</h1>
</header>

<main class="main-content">
    <h2 class="section-title">🔒 Завершение Покупки</h2>
    <p class="subtitle">Пожалуйста, проверьте детали заказа и заполните поля для оформления.</p>

    <div class="checkout-grid">
        <div class="form-column">
            <form class="checkout-form">
                
                <section class="form-section contact-info">
                    <h3>1. Ваши Контакты </h3>
                    
                    <div class="input-group">
                        <label for="name">Имя и Фамилия</label>
                        <input type="text" id="name" name="name" placeholder="Иван Иванов" required>
                    </div>

                    <div class="input-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="ivanov@example.com" required>
                    </div>

                    <div class="input-group">
                        <label for="phone">Телефон</label>
                        <input type="tel" id="phone" name="phone" placeholder="+7 (999) 000-00-00" required>
                    </div>
                </section>

                <section class="form-section delivery-info">
                    <h3>2. Получение Автомобиля </h3>
                    
                    <div class="input-group">
                        <label for="city">Город</label>
                        <input type="text" id="city" name="city" placeholder="Бишкек" required>
                    </div>

                    <div class="input-group">
                        <label for="address">Адрес (для документов)</label>
                        <input type="text" id="address" name="address" placeholder="Улица, дом, квартира/офис" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="comment">Комментарий к заказу (Необязательно)</label>
                        <textarea id="comment" name="comment" rows="3" placeholder="Укажите удобное время для звонка, вопросы..."></textarea>
                    </div>
                </section>

                <section class="form-section payment-info">
                    <h3>3. Способ Оплаты </h3>

                    <div class="radio-option">
                        <input type="radio" id="card" name="payment" value="card" checked>
                        <label for="card">Оплата Картой (Visa, MasterCard)</label>
                    </div>
                    
                    <div class="radio-option">
                        <input type="radio" id="bank_transfer" name="payment" value="bank_transfer">
                        <label for="bank_transfer">Безналичный Расчет (для юр. лиц)</label>
                    </div>
                    
                    <div class="radio-option">
                        <input type="radio" id="cash_office" name="payment" value="cash_office">
                        <label for="cash_office">Наличными в Офисе</label>
                    </div>
                </section>

            </form>
        </div>
        
        <div class="summary-column">
            <div class="order-summary">
                <h4>Общая Сводка Заказа</h4>
                
                <div class="summary-item product-line">
                    <span>Автомобиль: Унаа сатылат</span>
                    <span class="price-value">$100,000</span>
                </div>
                
                <div class="summary-item fee-line">
                    <span>Комиссия за оформление</span>
                    <span class="price-value">$0.00</span>
                </div>
                
                <div class="summary-total">
                    <p>ИТОГО К ОПЛАТЕ</p>
                    <span class="total-price">$100,000</span>
                </div>
                
                <button type="submit" class="place-order-button">
                    <b>Подтвердить и Оплатить</b>
                </button>
                
                <p class="security-note">
                    Ваши данные защищены. Мы не передаем информацию третьим лицам.
                </p>
            </div>
        </div>
    </div>
</main>

</body>
</html>