<footer class="pt-5 pb-3">
    <div class="container">
        <div class="row g-4 mb-4">

            {{-- Бренд --}}
            <div class="col-lg-3 col-md-6">
                <div class="footer-brand mb-3">AT<span>Logistic</span></div>
                <p class="small mb-3">
                    Ваш универсальный магазин. Электроника, одежда, товары для дома и многое другое.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="social-btn text-muted"><i class="bi bi-telegram"></i></a>
                    <a href="#" class="social-btn text-muted"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-btn text-muted"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-btn text-muted"><i class="bi bi-vk"></i></a>
                </div>
            </div>

            {{-- Каталог --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white mb-3">Каталог</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('shop.index', ['category' => 1]) }}">Электроника</a></li>
                    <li class="mb-2"><a href="{{ route('shop.index', ['category' => 2]) }}">Одежда и обувь</a></li>
                    <li class="mb-2"><a href="{{ route('shop.index', ['category' => 3]) }}">Дом и сад</a></li>
                    <li class="mb-2"><a href="{{ route('shop.index', ['category' => 4]) }}">Красота и здоровье</a></li>
                    <li class="mb-2"><a href="{{ route('shop.index', ['category' => 5]) }}">Аксессуары</a></li>
                </ul>
            </div>

            {{-- Покупателям --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white mb-3">Покупателям</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#">Как сделать заказ</a></li>
                    <li class="mb-2"><a href="#">Доставка и оплата</a></li>
                    <li class="mb-2"><a href="#">Возврат товара</a></li>
                    <li class="mb-2"><a href="#">Программа лояльности</a></li>
                </ul>
            </div>

            {{-- Компания --}}
            <div class="col-lg-2 col-md-6">
                <h6 class="text-white mb-3">Компания</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="#">О нас</a></li>
                    <li class="mb-2"><a href="#">Контакты</a></li>
                    <li class="mb-2"><a href="#">Вакансии</a></li>
                    <li class="mb-2"><a href="#">Блог</a></li>
                </ul>
            </div>

            {{-- Контакты --}}
            <div class="col-lg-3 col-md-6">
                <h6 class="text-white mb-3">Контакты</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2 text-primary"></i>
                        <a href="tel:+78001234567">8 800 123-45-67</a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2 text-primary"></i>
                        <a href="mailto:support@shophub.ru">support@shophub.ru</a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-clock me-2 text-primary"></i>
                        Пн–Вс: 9:00–21:00
                    </li>
                </ul>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p class="small mb-0">© {{ date('Y') }} ShopHub. Все права защищены.</p>
            <div class="d-flex gap-3">
                <a href="#" class="small">Политика конфиденциальности</a>
                <a href="#" class="small">Пользовательское соглашение</a>
            </div>
        </div>
    </div>
</footer>