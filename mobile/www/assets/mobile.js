const config = window.CAKE_APP_CONFIG || {};
const apiBaseUrl = (config.apiBaseUrl || 'https://reg-events.ru/tort').replace(/\/$/, '');
const basePricePerKg = Number(config.basePricePerKg || 3000);

const translations = {
  en: {
    brand: 'Your Cake',
    brandSubtitle: 'simple order',
    q1: 'How many people is the cake for?',
    q2: 'We calculated the weight',
    q3: 'Filling',
    q4: 'Print on the cake?',
    q5: 'Inscription on the cake board?',
    q6: 'Delivery date',
    q7: 'Delivery address',
    q8: 'Cake price estimate',
    guests: 'Guests',
    enough: 'Enough for the order',
    weightNote: 'About 200 g per person, rounded to 0.5 kg.',
    weightExtra: 'Base calculation %s + extra %e.',
    keep: 'Keep it',
    choose: 'This one',
    yesPrint: 'Yes, add print',
    uploadPrint: 'Upload image for print',
    yes: 'Yes',
    no: 'No',
    inscriptionText: 'What should it say?',
    dateLabel: 'When do you need the cake?',
    addressLabel: 'Where should we deliver?',
    total: 'Estimated total',
    finalNote: 'Final price is confirmed after checking print, decor and delivery address.',
    phone: 'Phone for confirmation',
    name: 'Name',
    back: 'Back',
    next: 'Next',
    submit: 'Send order',
    sending: 'Sending order...',
    sent: 'Order #%s has been sent. We will contact you to confirm.',
    sendError: 'Could not send the order',
    peopleWord: 'people',
    delivery: 'Delivery',
    mobileOrder: 'Mobile app order',
    currency: 'RUB',
    locale: 'en-US',
    fillings: [
      ['Chocolate', 'Rich cocoa sponge with chocolate cream.', 'chocolate.jpg'],
      ['Berry', 'Light cream with berry confit.', 'berry.jpg'],
      ['Mango passion', 'Bright tropical filling with mango and passion fruit.', 'mango-passion.jpg'],
      ['Pistachio raspberry', 'Nutty pistachio cream with raspberry.', 'pistachio-raspberry.jpg']
    ]
  },
  es: {
    brand: 'Tu Pastel',
    brandSubtitle: 'pedido simple',
    q1: '¿Para cuántas personas es el pastel?',
    q2: 'Calculamos el peso',
    q3: 'Relleno',
    q4: '¿Impresión en el pastel?',
    q5: '¿Texto en la base?',
    q6: 'Fecha de entrega',
    q7: 'Dirección de entrega',
    q8: 'Precio estimado',
    guests: 'Personas',
    enough: 'Suficiente para el pedido',
    weightNote: 'Aprox. 200 g por persona, redondeado a 0.5 kg.',
    weightExtra: 'Cálculo base %s + extra %e.',
    keep: 'Dejar así',
    choose: 'Este',
    yesPrint: 'Sí, agregar impresión',
    uploadPrint: 'Subir imagen para impresión',
    yes: 'Sí',
    no: 'No',
    inscriptionText: '¿Qué texto quieres?',
    dateLabel: '¿Cuándo necesitas el pastel?',
    addressLabel: '¿Dónde entregarlo?',
    total: 'Precio estimado',
    finalNote: 'El precio final se confirma después de revisar impresión, decoración y dirección.',
    phone: 'Teléfono para confirmar',
    name: 'Nombre',
    back: 'Atrás',
    next: 'Siguiente',
    submit: 'Enviar pedido',
    sending: 'Enviando pedido...',
    sent: 'Pedido #%s enviado. Te contactaremos para confirmar.',
    sendError: 'No se pudo enviar el pedido',
    peopleWord: 'personas',
    delivery: 'Entrega',
    mobileOrder: 'Pedido desde app móvil',
    currency: 'RUB',
    locale: 'es-ES',
    fillings: [
      ['Chocolate', 'Bizcocho de cacao con crema de chocolate.', 'chocolate.jpg'],
      ['Frutos rojos', 'Crema ligera con confit de frutos rojos.', 'berry.jpg'],
      ['Mango maracuyá', 'Relleno tropical con mango y maracuyá.', 'mango-passion.jpg'],
      ['Pistacho frambuesa', 'Crema de pistacho con frambuesa.', 'pistachio-raspberry.jpg']
    ]
  },
  ru: {
    brand: 'Ваш Торт',
    brandSubtitle: 'простой заказ',
    q1: 'Для скольки человек торт?',
    q2: 'Мы посчитали вес',
    q3: 'Начинка',
    q4: 'Печать на торте?',
    q5: 'Надпись на подложке?',
    q6: 'Дата доставки',
    q7: 'Адрес доставки',
    q8: 'Стоимость торта',
    guests: 'Гостей',
    enough: 'Будет достаточно',
    weightNote: 'Около 200 г на человека, округляем до 0.5 кг.',
    weightExtra: 'Базовый расчет %s + запас %e.',
    keep: 'Оставить',
    choose: 'Эта',
    yesPrint: 'Да, добавить печать',
    uploadPrint: 'Загрузить картинку',
    yes: 'Да',
    no: 'Нет',
    inscriptionText: 'Какая надпись?',
    dateLabel: 'Когда нужен торт?',
    addressLabel: 'Куда доставить?',
    total: 'Расчет стоимости',
    finalNote: 'Финальную цену подтвердим после проверки печати, декора и адреса.',
    phone: 'Телефон для подтверждения',
    name: 'Имя',
    back: 'Назад',
    next: 'Далее',
    submit: 'Отправить заказ',
    sending: 'Отправляем заказ...',
    sent: 'Заказ #%s отправлен. Мы свяжемся для подтверждения.',
    sendError: 'Не удалось отправить заказ',
    peopleWord: 'человек',
    delivery: 'Доставка',
    mobileOrder: 'Заказ из мобильного приложения',
    currency: 'RUB',
    locale: 'ru-RU',
    fillings: [
      ['Шоколадная', 'Насыщенный шоколадный бисквит и крем.', 'chocolate.jpg'],
      ['Ягодная', 'Легкий крем с ягодным конфи.', 'berry.jpg'],
      ['Манго-маракуйя', 'Тропическая начинка с манго и маракуйей.', 'mango-passion.jpg'],
      ['Фисташка-малина', 'Фисташковый крем с малиной.', 'pistachio-raspberry.jpg']
    ]
  }
};

const form = document.querySelector('#cakeForm');
const steps = Array.from(document.querySelectorAll('.step'));
const statusBox = document.querySelector('#status');
const progressBar = document.querySelector('#progressBar');
const stepLabel = document.querySelector('#stepLabel');
const nextBtn = document.querySelector('#nextBtn');
const prevBtn = document.querySelector('#prevBtn');
const submitBtn = document.querySelector('#submitBtn');
const weightValue = document.querySelector('#weightValue');
const weightNote = document.querySelector('#weightNote');
const finalPrice = document.querySelector('#finalPrice');
const fillingsBox = document.querySelector('#fillings');
const printFileField = document.querySelector('#printFileField');
const inscriptionField = document.querySelector('#inscriptionField');

let lang = localStorage.getItem('cake_mobile_lang') || config.defaultLang || 'en';
let currentStep = 0;
let extraWeight = 0;

function copy() {
  return translations[lang] || translations.en;
}

function field(name) {
  return form.elements[name];
}

function value(name) {
  const item = field(name);
  return item ? item.value || '' : '';
}

function peopleCount() {
  return Math.max(1, Math.min(80, Number(value('people_count') || 1)));
}

function recommendedWeight(people) {
  return Math.max(1.5, Math.ceil(people * 0.2 * 2) / 2);
}

function currentWeight() {
  return recommendedWeight(peopleCount()) + extraWeight;
}

function formatWeight(weight) {
  const number = Number(weight.toFixed(1)).toString();
  return `${number} kg`;
}

function formatMoney(amount) {
  return new Intl.NumberFormat(copy().locale, {
    style: 'currency',
    currency: copy().currency,
    maximumFractionDigits: 0
  }).format(amount);
}

function setLang(nextLang) {
  lang = translations[nextLang] ? nextLang : 'en';
  localStorage.setItem('cake_mobile_lang', lang);
  document.documentElement.lang = lang;
  document.querySelectorAll('[data-i18n]').forEach((node) => {
    node.textContent = copy()[node.dataset.i18n] || node.textContent;
  });
  document.querySelectorAll('[data-lang]').forEach((button) => {
    button.classList.toggle('active', button.dataset.lang === lang);
  });
  renderFillings();
  updateState();
}

function renderFillings() {
  fillingsBox.innerHTML = copy().fillings.map((item, index) => {
    const checked = index === 0 ? 'checked' : '';
    const selected = index === 0 ? 'selected' : '';
    const image = `${apiBaseUrl}/assets/images/fillings/${item[2]}`;
    return `
      <label class="filling ${selected}">
        <input type="radio" name="filling" value="${item[0]}" ${checked} required>
        <img src="${image}" alt="${item[0]}">
        <span>
          <strong>${item[0]}</strong>
          <small>${item[1]}</small>
          <em>${copy().choose}</em>
        </span>
      </label>
    `;
  }).join('');
}

function setStep(index) {
  currentStep = Math.max(0, Math.min(index, steps.length - 1));
  steps.forEach((step, stepIndex) => step.classList.toggle('active', stepIndex === currentStep));
  stepLabel.textContent = `${currentStep + 1} / ${steps.length}`;
  progressBar.style.width = `${((currentStep + 1) / steps.length) * 100}%`;
  prevBtn.disabled = currentStep === 0;
  nextBtn.style.display = currentStep === steps.length - 1 ? 'none' : 'block';
  submitBtn.style.display = currentStep === steps.length - 1 ? 'block' : 'none';
  updateState();
}

function updateState() {
  const people = peopleCount();
  const baseWeight = recommendedWeight(people);
  const weight = currentWeight();
  const price = Math.round(weight * basePricePerKg);
  const wantsPrint = value('print_needed') === 'yes';
  const wantsInscription = value('inscription_needed') === 'yes';

  field('people_count').value = people;
  field('weight_kg').value = weight.toFixed(1);
  field('servings').value = `${people} ${copy().peopleWord}`;
  field('delivery_type').value = copy().delivery;
  field('decor').value = wantsPrint ? copy().yesPrint : copy().no;
  field('comment').value = `${copy().mobileOrder}; lang=${lang}`;

  printFileField.hidden = !wantsPrint;
  field('reference_file').required = wantsPrint;
  inscriptionField.hidden = !wantsInscription;
  field('inscription').required = wantsInscription;
  if (!wantsInscription) {
    field('inscription').value = '';
  }

  weightValue.textContent = formatWeight(weight);
  weightNote.textContent = extraWeight > 0
    ? copy().weightExtra.replace('%s', formatWeight(baseWeight)).replace('%e', formatWeight(extraWeight))
    : copy().weightNote;
  finalPrice.textContent = formatMoney(price);

  document.querySelectorAll('.filling').forEach((card) => {
    const input = card.querySelector('input');
    card.classList.toggle('selected', input.checked);
  });
}

function validateStep() {
  const required = Array.from(steps[currentStep].querySelectorAll('[required]'));
  return required.every((item) => item.reportValidity());
}

document.querySelectorAll('[data-lang]').forEach((button) => {
  button.addEventListener('click', () => setLang(button.dataset.lang));
});

document.querySelectorAll('[data-count]').forEach((button) => {
  button.addEventListener('click', () => {
    field('people_count').value = peopleCount() + Number(button.dataset.count);
    extraWeight = 0;
    updateState();
  });
});

document.querySelectorAll('[data-people]').forEach((button) => {
  button.addEventListener('click', () => {
    field('people_count').value = button.dataset.people;
    extraWeight = 0;
    updateState();
  });
});

document.querySelectorAll('[data-extra]').forEach((button) => {
  button.addEventListener('click', () => {
    extraWeight = Number(button.dataset.extra || 0);
    document.querySelectorAll('[data-extra]').forEach((item) => item.classList.toggle('active', item === button));
    updateState();
  });
});

prevBtn.addEventListener('click', () => setStep(currentStep - 1));
nextBtn.addEventListener('click', () => {
  if (validateStep()) {
    setStep(currentStep + 1);
  }
});

form.addEventListener('input', (event) => {
  if (event.target.name === 'people_count') {
    extraWeight = 0;
    document.querySelectorAll('[data-extra]').forEach((item) => item.classList.remove('active'));
  }
  updateState();
});
form.addEventListener('change', updateState);

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  if (!validateStep()) {
    return;
  }

  statusBox.classList.remove('error');
  statusBox.textContent = copy().sending;
  submitBtn.disabled = true;

  try {
    const response = await fetch(`${apiBaseUrl}/submit_order.php`, {
      method: 'POST',
      body: new FormData(form)
    });
    const result = await response.json();
    if (!response.ok || !result.ok) {
      throw new Error(result.error || copy().sendError);
    }
    statusBox.textContent = copy().sent.replace('%s', result.order_id);
    form.reset();
    extraWeight = 0;
    setStep(0);
  } catch (error) {
    statusBox.classList.add('error');
    statusBox.textContent = error.message || copy().sendError;
  } finally {
    submitBtn.disabled = false;
    updateState();
  }
});

setLang(lang);
setStep(0);
