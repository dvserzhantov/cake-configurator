const form = document.querySelector('#cakeForm');
const steps = Array.from(document.querySelectorAll('.step'));
const tabs = Array.from(document.querySelectorAll('.step-tab'));
const prevButton = document.querySelector('#prevStep');
const nextButton = document.querySelector('#nextStep');
const submitButton = document.querySelector('#submitOrder');
const summaryList = document.querySelector('#summaryList');
const priceValue = document.querySelector('#priceValue');
const finalPrice = document.querySelector('#finalPrice');
const weightValue = document.querySelector('#weightValue');
const weightExplain = document.querySelector('#weightExplain');
const statusBox = document.querySelector('#formStatus');
const basePrice = Number(window.CONFIGURATOR_DATA?.basePricePerKg || 3000);
const copy = window.CONFIGURATOR_DATA?.copy || {};

let currentStep = 0;
let extraWeight = 0;

const money = new Intl.NumberFormat('ru-RU', {
    style: 'currency',
    currency: 'RUB',
    maximumFractionDigits: 0,
});

function getField(name) {
    return form.elements[name];
}

function getValue(name) {
    const field = getField(name);
    if (!field) {
        return '';
    }

    if (field instanceof RadioNodeList) {
        return field.value || '';
    }

    return field.value || '';
}

function peopleCount() {
    const value = Number(getValue('people_count') || 1);
    return Math.max(1, Math.min(80, value));
}

function recommendedWeight(people) {
    return Math.max(1.5, Math.ceil(people * 0.2 * 2) / 2);
}

function currentWeight() {
    return recommendedWeight(peopleCount()) + extraWeight;
}

function formatWeight(value) {
    return `${Number(value.toFixed(1)).toString().replace('.', ',')} кг`;
}

function setStep(index) {
    currentStep = Math.max(0, Math.min(index, steps.length - 1));
    steps.forEach((step, stepIndex) => step.classList.toggle('active', stepIndex === currentStep));
    tabs.forEach((tab, tabIndex) => tab.classList.toggle('active', tabIndex === currentStep));
    prevButton.disabled = currentStep === 0;
    nextButton.style.display = currentStep === steps.length - 1 ? 'none' : 'inline-block';
    submitButton.style.display = currentStep === steps.length - 1 ? 'inline-block' : 'none';
    updateState();
}

function updateState() {
    const people = peopleCount();
    const baseWeight = recommendedWeight(people);
    const weight = currentWeight();
    const price = Math.round(weight * basePrice);
    const printEnabled = getValue('decor') !== (copy.print_no || 'No');
    const inscriptionEnabled = getValue('inscription_needed') === 'yes';
    const printInput = getField('reference_file');
    const inscriptionInput = getField('inscription');

    getField('people_count').value = people;
    getField('servings').value = `${people} человек`;
    getField('weight_kg').value = weight.toFixed(1);
    document.querySelector('[data-print-file]').hidden = !printEnabled;
    document.querySelector('[data-inscription-field]').hidden = !inscriptionEnabled;
    printInput.required = printEnabled;
    inscriptionInput.required = inscriptionEnabled;
    if (!inscriptionEnabled) {
        inscriptionInput.value = '';
    }

    weightValue.textContent = formatWeight(weight);
    weightExplain.textContent = extraWeight > 0
        ? `Базовый расчет ${formatWeight(baseWeight)} + запас ${formatWeight(extraWeight)}.`
        : (copy.weight_note || 'About 200 g per person, rounded to 0.5 kg.');
    priceValue.textContent = money.format(price);
    finalPrice.textContent = money.format(price);

    const items = [
        [copy.summary_guests || 'Guests', `${people}`],
        [copy.summary_weight || 'Weight', formatWeight(weight)],
        [copy.summary_filling || 'Filling', getValue('filling') || (copy.not_selected || 'Not selected')],
        [copy.summary_print || 'Print', printEnabled ? (copy.yes || 'Yes') : (copy.no || 'No')],
        [copy.summary_inscription || 'Inscription', getValue('inscription') || (copy.no || 'No')],
        [copy.summary_date || 'Date', getValue('delivery_date') || (copy.not_selected || 'Not selected')],
        [copy.summary_address || 'Address', getValue('delivery_address') || (copy.not_set || 'Not set')],
    ];

    summaryList.innerHTML = items.map(([label, value]) => `
        <div class="summary-item">
            <span>${label}</span>
            <strong>${value}</strong>
        </div>
    `).join('');
}

function validateCurrentStep() {
    const required = Array.from(steps[currentStep].querySelectorAll('[required]'));
    for (const field of required) {
        if (!field.reportValidity()) {
            return false;
        }
    }
    return true;
}

prevButton.addEventListener('click', () => setStep(currentStep - 1));
nextButton.addEventListener('click', () => {
    if (validateCurrentStep()) {
        setStep(currentStep + 1);
    }
});

tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        const target = Number(tab.dataset.stepTarget || 0);
        if (target <= currentStep || validateCurrentStep()) {
            setStep(target);
        }
    });
});

document.querySelector('[data-people-minus]').addEventListener('click', () => {
    getField('people_count').value = peopleCount() - 1;
    extraWeight = 0;
    updateState();
});

document.querySelector('[data-people-plus]').addEventListener('click', () => {
    getField('people_count').value = peopleCount() + 1;
    extraWeight = 0;
    updateState();
});

document.querySelectorAll('[data-people]').forEach((button) => {
    button.addEventListener('click', () => {
        getField('people_count').value = button.dataset.people;
        extraWeight = 0;
        updateState();
    });
});

document.querySelectorAll('[data-add-weight]').forEach((button) => {
    button.addEventListener('click', () => {
        extraWeight = Number(button.dataset.addWeight || 0);
        document.querySelectorAll('[data-add-weight]').forEach((item) => item.classList.toggle('active', item === button));
        updateState();
    });
});

form.addEventListener('input', (event) => {
    if (event.target.name === 'people_count') {
        extraWeight = 0;
        document.querySelectorAll('[data-add-weight]').forEach((item) => item.classList.remove('active'));
    }
    updateState();
});
form.addEventListener('change', updateState);

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!validateCurrentStep()) {
        return;
    }

    statusBox.classList.remove('error');
    statusBox.textContent = copy.sending || 'Sending order...';
    submitButton.disabled = true;

    try {
        const response = await fetch('submit_order.php', {
            method: 'POST',
            body: new FormData(form),
        });
        const result = await response.json();
        if (!response.ok || !result.ok) {
            throw new Error(result.error || copy.send_error || 'Could not send the order');
        }

        const sentTemplate = copy.sent || 'Order #%s has been sent. We will contact you to confirm.';
        statusBox.textContent = sentTemplate.replace('%s', result.order_id);
        form.reset();
        extraWeight = 0;
        setStep(0);
    } catch (error) {
        statusBox.classList.add('error');
        statusBox.textContent = error.message;
    } finally {
        submitButton.disabled = false;
        updateState();
    }
});

setStep(0);
