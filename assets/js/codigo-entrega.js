(() => {
    const houseBox = document.querySelector('#casa-box');
    const houseSelect = document.querySelector('#casa');
    const codeInput = document.querySelector('#codigo');
    const saveButton = document.querySelector('#salvar');
    const removeButton = document.querySelector('#remover');
    const message = document.querySelector('#mensagem');
    let csrf = '';
    let houses = [];

    function show(text, ok) {
        message.textContent = text;
        message.className = 'alert mt-3 ' + (ok ? 'alert-success' : 'alert-danger');
    }

    function selectedHouse() {
        return houses.find((house) => String(house.id) === String(houseSelect.value)) || null;
    }

    function fillCode() {
        const house = selectedHouse();
        codeInput.value = house ? house.codigo || '' : '';
        removeButton.classList.toggle('d-none', !codeInput.value);
    }

    async function save(code) {
        const house = selectedHouse();
        if (!house) {
            show('Selecione uma residência.', false);
            return;
        }
        saveButton.disabled = true;
        removeButton.disabled = true;
        try {
            const response = await fetch('../api/codigo-entrega.php', {
                method: 'POST',
                cache: 'no-store',
                headers: {'Content-Type': 'application/json', 'X-CSRF-Token': csrf},
                body: JSON.stringify({id_casa: house.id, codigo: code})
            });
            const data = await response.json();
            if (!data.ok) {
                throw new Error(data.erro);
            }
            show(data.mensagem, true);
            document.body.classList.add('resident-form-success');
            setTimeout(() => window.portariaNavegar('painel.php'), 850);
        } catch (error) {
            show(error.message || 'Não foi possível salvar o código.', false);
            saveButton.disabled = false;
            removeButton.disabled = false;
        }
    }

    fetch('../api/codigo-entrega.php', {cache: 'no-store'})
        .then((response) => response.json())
        .then((data) => {
            if (!data.ok) {
                throw new Error(data.erro);
            }
            csrf = data.csrf;
            houses = data.casas;
            houseSelect.textContent = '';
            houses.forEach((house) => {
                const option = document.createElement('option');
                option.value = house.id;
                option.textContent = house.nome;
                houseSelect.appendChild(option);
            });
            if (houses.length > 1) {
                houseBox.classList.remove('d-none');
            }
            if (!houses.length) {
                throw new Error('Nenhuma residência vinculada ao seu usuário.');
            }
            fillCode();
            codeInput.focus();
        })
        .catch((error) => {
            show(error.message || 'Não foi possível carregar sua residência.', false);
            saveButton.disabled = true;
        });

    houseSelect.onchange = fillCode;
    codeInput.oninput = () => {
        codeInput.value = codeInput.value.replace(/[^a-zA-Z0-9-]/g, '').slice(0, 30);
    };
    saveButton.onclick = () => save(codeInput.value.trim());
    removeButton.onclick = () => save('');
})();
