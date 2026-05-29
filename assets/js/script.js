
function aplicarMascaraTelefone(campo) {
    campo.addEventListener('input', function () {
        let valor = this.value.replace(/\D/g, '');     // Remove tudo que não é dígito

        if (valor.length > 11) valor = valor.slice(0, 11);   // Limita a 11 dígitos

        if (valor.length > 10) {
            valor = valor.replace(/^(\d{2})(\d{5})(\d{4})$/, '($1) $2-$3');
        } else if (valor.length > 6) {
            valor = valor.replace(/^(\d{2})(\d{4,5})(\d{0,4})$/, '($1) $2-$3');
        } else if (valor.length > 2) {
            valor = valor.replace(/^(\d{2})(\d+)$/, '($1) $2');
        } else if (valor.length > 0) {
            valor = valor.replace(/^(\d+)$/, '($1');
        }

        this.value = valor;
    });
}

const campoTelefone = document.getElementById('telefone');
if (campoTelefone) aplicarMascaraTelefone(campoTelefone);



/**
 * Abre o modal de confirmação de exclusão.
 * @param {number} id   - ID do aluno a excluir
 * @param {string} nome - Nome do aluno (para exibir na mensagem)
 */
function confirmarExclusao(id, nome) {
    const modal   = document.getElementById('modalOverlay');
    const msg     = document.getElementById('modalMensagem');
    const inputId = document.getElementById('idExcluir');

    if (!modal) return;

    msg.textContent = `Você está prestes a excluir o aluno "${nome}".`;
    inputId.value   = id;

    modal.classList.add('ativo');
    modal.setAttribute('aria-hidden', 'false');

    const btnCancelar = modal.querySelector('.btn-neutro');
    if (btnCancelar) btnCancelar.focus();
}

/**
 * Fecha o modal de confirmação.
 */
function fecharModal() {
    const modal = document.getElementById('modalOverlay');
    if (!modal) return;
    modal.classList.remove('ativo');
    modal.setAttribute('aria-hidden', 'true');
}

// Fecha o modal ao clicar no overlay
const modalOverlay = document.getElementById('modalOverlay');
if (modalOverlay) {
    modalOverlay.addEventListener('click', function (e) {
        if (e.target === this) fecharModal();
    });
}

// Fecha o modal com a tecla Escape (acessibilidade)
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') fecharModal();
});

const formCadastro = document.getElementById('formCadastro');

if (formCadastro) {
    formCadastro.addEventListener('submit', function (e) {
        let valido = true;

        document.querySelectorAll('.campo-erro').forEach(el => el.textContent = '');
        document.querySelectorAll('.input-erro').forEach(el => el.classList.remove('input-erro'));

        const campos = [
            { id: 'nome',           msg: 'Por favor, informe o nome do aluno.'       },
            { id: 'data_nasc',      msg: 'Por favor, informe a data de nascimento.'  },
            { id: 'genero',         msg: 'Por favor, selecione o gênero.'            },
            { id: 'responsavel',    msg: 'Por favor, informe o nome do responsável.' },
            { id: 'telefone',       msg: 'Por favor, informe o telefone.'            },
            { id: 'nivel_suporte',  msg: 'Por favor, selecione o nível de suporte.'  },
        ];

        campos.forEach(({ id, msg }) => {
            const campo = document.getElementById(id);
            const erro  = document.getElementById(`erro-${id}`);
            if (campo && !campo.value.trim()) {
                exibirErro(campo, erro, msg);
                valido = false;
            }
        });

        const campoEmail = document.getElementById('email');
        const erroEmail  = document.getElementById('erro-email');
        if (campoEmail) {
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!campoEmail.value.trim()) {
                exibirErro(campoEmail, erroEmail, 'Por favor, informe o e-mail.');
                valido = false;
            } else if (!regexEmail.test(campoEmail.value.trim())) {
                exibirErro(campoEmail, erroEmail, 'Formato de e-mail inválido.');
                valido = false;
            }
        }

        if (campoTelefone) {
            const erroTel = document.getElementById('erro-telefone');
            if (campoTelefone.value.replace(/\D/g, '').length < 10) {
                exibirErro(campoTelefone, erroTel, 'Telefone incompleto. Use o formato (XX) XXXXX-XXXX.');
                valido = false;
            }
        }

        if (!valido) {
            e.preventDefault();
            const primeiroErro = document.querySelector('.input-erro');
            if (primeiroErro) primeiroErro.scrollIntoView({ behavior: 'smooth', block: 'center' });

            mostrarAlertaJS('⚠️ Corrija os campos destacados antes de continuar.', 'erro');
        }
    });
}

function exibirErro(campo, spanErro, mensagem) {
    if (campo)     campo.classList.add('input-erro');
    if (spanErro)  spanErro.textContent = mensagem;
}

function mostrarAlertaJS(mensagem, tipo = 'aviso') {
    const alertaExistente = document.getElementById('alertaJS');
    if (alertaExistente) alertaExistente.remove();

    const div = document.createElement('div');
    div.id        = 'alertaJS';
    div.className = `alerta alerta-${tipo} alerta-js`;
    div.setAttribute('role', 'alert');
    div.innerHTML = mensagem;

    const form = document.getElementById('formCadastro');
    if (form) form.insertAdjacentElement('beforebegin', div);

    setTimeout(() => div.remove(), 6000);
}

const menuToggle  = document.getElementById('menuToggle');
const navMenu     = document.getElementById('navMenu');
const menuOverlay = document.getElementById('menuOverlay');

if (menuToggle && navMenu) {

    menuToggle.addEventListener('click', function () {
        const aberto = navMenu.classList.toggle('aberto');
        menuToggle.classList.toggle('ativo', aberto);
        menuToggle.setAttribute('aria-expanded', aberto.toString());

        if (menuOverlay) menuOverlay.classList.toggle('ativo', aberto);
    });

    if (menuOverlay) {
        menuOverlay.addEventListener('click', fecharMenu);
    }

    navMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', fecharMenu);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') fecharMenu();
    });
}

function fecharMenu() {
    if (!navMenu) return;
    navMenu.classList.remove('aberto');
    menuToggle?.classList.remove('ativo');
    menuToggle?.setAttribute('aria-expanded', 'false');
    menuOverlay?.classList.remove('ativo');
}

const alertaServidor = document.getElementById('alertaServidor');
if (alertaServidor) {
    setTimeout(() => {
        alertaServidor.style.transition = 'opacity 0.5s ease';
        alertaServidor.style.opacity    = '0';
        setTimeout(() => alertaServidor.remove(), 500);
    }, 5000);
}
