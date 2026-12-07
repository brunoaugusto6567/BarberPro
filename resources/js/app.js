function obterTemaSalvo() {
    try {
        return localStorage.getItem('barberpro-tema') || 'dark';
    } catch (erro) {
        return 'dark';
    }
}

function aplicarTema(tema) {
    const temaValido = tema === 'dark' ? 'dark' : 'light';

    document.documentElement.classList.toggle(
        'dark',
        temaValido === 'dark'
    );

    try {
        localStorage.setItem('barberpro-tema', temaValido);
    } catch (erro) {
        console.warn('Não foi possível salvar o tema.', erro);
    }
}

// Aplica a preferência salva.
aplicarTema(obterTemaSalvo());

// Alterna o tema ao clicar no botão.
// A delegação permite funcionar mesmo com elementos carregados depois.
document.addEventListener('click', function (event) {
    const botao = event.target.closest('[data-theme-toggle]');

    if (!botao) return;

    const temaAtual = document.documentElement.classList.contains('dark')
        ? 'dark'
        : 'light';

    aplicarTema(temaAtual === 'dark' ? 'light' : 'dark');
});
