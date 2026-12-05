const rupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
const decimal = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 3 });

function rp(value) {
    return 'Rp ' + rupiah.format(Math.round(Number(value) || 0));
}

export function initCalculator() {
    const root = document.querySelector('[data-calculator]');
    const configElement = document.getElementById('calculator-config');

    if (!root || !configElement) {
        return;
    }

    const config = JSON.parse(configElement.textContent);
    const token = document.querySelector('#bom-cart-form input[name="_token"]')?.value;
    let timer = null;
    let lastResult = null;

    const components = root.querySelector('[data-bom-components]');
    const wastage = root.querySelector('[data-wastage]');
    const wastageDisplay = root.querySelector('[data-wastage-display]');

    const collectPayload = () => {
        const inputs = {};
        root.querySelectorAll('[data-input]').forEach((element) => {
            const value = Number(element.value);
            if (Number.isFinite(value)) {
                inputs[element.dataset.input] = value;
            }
        });

        const openings = {};
        root.querySelectorAll('[data-opening]').forEach((element) => {
            openings[element.dataset.opening] = Number.parseInt(element.value || '0', 10);
        });

        return {
            work: config.work.slug,
            method: root.querySelector('input[name="method"]:checked')?.value ?? config.method,
            wastage: Number(wastage?.value ?? config.work.default_wastage),
            inputs,
            openings,
        };
    };

    const setText = (selector, value) => {
        const element = root.querySelector(selector);
        if (element) {
            element.textContent = value;
        }
    };

    const render = (result) => {
        lastResult = result;

        setText('[data-bom-basis]', decimal.format(result.basis));
        setText('[data-bom-waste]', '+' + decimal.format(collectPayload().wastage) + '%');
        setText('[data-bom-subtotal]', rp(result.subtotal));
        setText('[data-bom-discount]', '-' + rp(result.discount));
        setText('[data-bom-tax]', rp(result.tax));
        setText('[data-bom-total]', rp(result.grand_total));
        setText('[data-bom-weight]', decimal.format(result.weight_kg / 1000) + ' Ton');
        setText('[data-bom-truck]', result.truck ? `${result.truck.count} ${result.truck.name}` : 'Tidak perlu armada');

        const payload = collectPayload();
        setText('[data-bom-dims]', Object.values(payload.inputs).join(' x ') + ' m');

        const openingArea = config.openings.reduce((total, opening) => {
            return total + (Number(payload.openings[opening.id] ?? 0) * opening.area_m2);
        }, 0);
        setText('[data-bom-void]', '-' + decimal.format(openingArea) + ' m²');

        if (components) {
            components.replaceChildren();

            if (!result.components.length) {
                const empty = document.createElement('p');
                empty.className = 'font-body-sm text-body-sm text-secondary italic';
                empty.textContent = 'Tidak ada komponen material untuk perhitungan ini.';
                components.append(empty);
            }

            result.components.forEach((component) => {
                const row = document.createElement('div');
                row.className = 'p-space-md bg-surface-container-low rounded-lg flex items-center justify-between gap-2';

                const info = document.createElement('div');
                info.className = 'flex items-start gap-space-sm';

                const icon = document.createElement('div');
                icon.className = 'w-8 h-8 rounded bg-surface-container-high flex items-center justify-center text-primary shrink-0 mt-0.5';
                const iconText = document.createElement('span');
                iconText.className = 'material-symbols-outlined text-lg';
                iconText.textContent = 'inventory_2';
                icon.append(iconText);

                const text = document.createElement('div');
                const name = document.createElement('span');
                name.className = 'font-label-lg text-label-lg font-bold text-on-surface block leading-tight';
                name.textContent = component.name;

                const qty = document.createElement('span');
                qty.className = 'font-body-sm text-body-sm text-secondary';
                qty.textContent = `${decimal.format(component.qty_sell)} ${component.sell_unit}`;

                text.append(name, qty);
                info.append(icon, text);

                const price = document.createElement('div');
                price.className = 'text-right';

                const cost = document.createElement('span');
                cost.className = 'font-label-lg text-label-lg font-extrabold text-on-surface block';
                cost.textContent = rp(component.subtotal);

                const unitPrice = document.createElement('span');
                unitPrice.className = 'font-body-sm text-body-sm text-secondary';
                unitPrice.textContent = `@ ${rp(component.unit_price)}/${component.sell_unit}`;

                price.append(cost, unitPrice);
                row.append(info, price);
                components.append(row);
            });
        }

        const whatsapp = root.querySelector('[data-whatsapp]');
        if (whatsapp) {
            const message = `Halo KaryaMaterial, hasil simulasi ${config.work.name}: total estimasi ${rp(result.grand_total)}. Mohon dibantu penawaran resminya.`;
            whatsapp.href = 'https://wa.me/6281288995279?text=' + encodeURIComponent(message);
        }
    };

    const calculate = async () => {
        try {
            const response = await fetch(config.routes.calculate, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify(collectPayload()),
            });

            if (!response.ok) {
                throw new Error('Kalkulasi gagal: ' + response.status);
            }

            render(await response.json());
        } catch (error) {
            console.error(error);
            if (components) {
                components.replaceChildren();
                const message = document.createElement('p');
                message.className = 'font-body-sm text-body-sm text-error';
                message.textContent = 'Gagal menghitung. Periksa kembali dimensi yang diisi.';
                components.append(message);
            }
        }
    };

    const schedule = () => {
        window.clearTimeout(timer);
        timer = window.setTimeout(calculate, 250);
    };

    root.addEventListener('input', schedule);
    root.addEventListener('change', schedule);

    root.querySelectorAll('[data-delta]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.countTarget);
            if (!target) {
                return;
            }

            const min = Number(target.min || 0);
            const max = Number(target.max || 50);
            const next = Math.min(max, Math.max(min, Number(target.value || 0) + Number(button.dataset.delta)));
            target.value = next;
            schedule();
        });
    });

    if (wastage && wastageDisplay) {
        wastage.addEventListener('input', () => {
            wastageDisplay.textContent = decimal.format(wastage.value) + '%';
        });
    }

    root.querySelector('[data-add-to-cart]')?.addEventListener('click', () => {
        const form = document.getElementById('bom-cart-form');
        if (!form) {
            return;
        }

        form.querySelectorAll('input[data-generated]').forEach((input) => input.remove());

        const payload = collectPayload();
        const add = (name, value) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
            input.dataset.generated = '1';
            form.append(input);
        };

        add('work', payload.work);
        add('method', payload.method);
        add('wastage', payload.wastage);
        Object.entries(payload.inputs).forEach(([code, value]) => add(`inputs[${code}]`, value));
        Object.entries(payload.openings).forEach(([id, value]) => add(`openings[${id}]`, value));

        form.submit();
    });

    calculate();
}
