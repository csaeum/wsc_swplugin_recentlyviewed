import Plugin from 'src/plugin-system/plugin.class';

export default class WscRecentlyViewedSlider extends Plugin {
    static options = {
        containerSelector: '[data-product-slider-container]',
        prevButtonSelector: '.product-slider-control-prev',
        nextButtonSelector: '.product-slider-control-next',
        scrollAmount: 300
    };

    init() {
        this._container = this.el.querySelector(this.options.containerSelector);
        this._prevButton = this.el.querySelector(this.options.prevButtonSelector);
        this._nextButton = this.el.querySelector(this.options.nextButtonSelector);

        if (!this._container || !this._prevButton || !this._nextButton) {
            return;
        }

        this._registerEvents();
        this._updateButtonStates();
    }

    _registerEvents() {
        this._prevButton.addEventListener('click', this._onPrevClick.bind(this));
        this._nextButton.addEventListener('click', this._onNextClick.bind(this));
        this._container.addEventListener('scroll', this._onScroll.bind(this));
    }

    _onPrevClick() {
        this._container.scrollBy({
            left: -this.options.scrollAmount,
            behavior: 'smooth'
        });
    }

    _onNextClick() {
        this._container.scrollBy({
            left: this.options.scrollAmount,
            behavior: 'smooth'
        });
    }

    _onScroll() {
        this._updateButtonStates();
    }

    _updateButtonStates() {
        const scrollLeft = this._container.scrollLeft;
        const maxScroll = this._container.scrollWidth - this._container.clientWidth;

        // Disable prev button if at start
        this._prevButton.disabled = scrollLeft <= 0;

        // Disable next button if at end
        this._nextButton.disabled = scrollLeft >= maxScroll - 1; // -1 for rounding
    }
}
