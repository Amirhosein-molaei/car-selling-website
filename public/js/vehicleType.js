(() => {
    /** Switches the form texts, placeholders and option lists of the selected vehicle type. */
    const form = document.querySelector('[data-vehicle-form]');
    if (!form) return;

    const filterSelect = (select, type) => {
        if (!select) return;

        let selectedIsHidden = false;

        select.querySelectorAll('option[data-vehicle]').forEach((option) => {
            const matches = option.dataset.vehicle === type || option.dataset.vehicle === 'both';
            option.hidden = !matches;
            option.disabled = !matches;
            if (option.selected && !matches) selectedIsHidden = true;
        });

        if (selectedIsHidden) select.value = '';
    };

    const applyType = () => {
        const checked = form.querySelector('input[name="vehicle_type"]:checked');
        const type = checked ? checked.value : 'car';

        form.querySelectorAll('select[data-vehicle-select]').forEach((select) => {
            filterSelect(select, type);
        });

        form.querySelectorAll('[data-vehicle-word]').forEach((element) => {
            element.textContent = type === 'motorcycle' ? 'موتورسیکلت' : 'خودرو';
        });

        form.querySelectorAll('[data-vehicle-text]').forEach((element) => {
            element.textContent = type === 'motorcycle' ? element.dataset.textMoto : element.dataset.textCar;
        });

        form.querySelectorAll('[data-vehicle-placeholder]').forEach((element) => {
            element.placeholder = type === 'motorcycle'
                ? element.dataset.placeholderMoto
                : element.dataset.placeholderCar;
        });

        form.querySelectorAll('[data-vehicle-feature]').forEach((label) => {
            const matches = label.dataset.vehicleFeature === type;
            label.hidden = !matches;

            const input = label.querySelector('input');
            if (input) input.disabled = !matches;
        });
    };

    form.querySelectorAll('input[name="vehicle_type"]').forEach((input) => {
        input.addEventListener('change', applyType);
    });

    applyType();
})();
