$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

/* Função que abre o dropdown*/
function menu() {
    return {
        openDropdown: null,
        toggleDropdown(name) {
            this.openDropdown = this.openDropdown === name ? null : name;
        }
    }
}
document.querySelectorAll('.sidebar-dropdown-toggle').forEach(function (item) {
    item.addEventListener('click', function (e) {
        e.preventDefault()
        const parent = item.closest('.group')
        if (parent.classList.contains('selected')) {
            parent.classList.remove('selected')
        } else {
            document.querySelectorAll('.sidebar-dropdown-toggle').forEach(function (i) {
                i.closest('.group').classList.remove('selected')
            })
            parent.classList.add('selected')
        }
    })
})

/** função que esconde as mensagem */
$(document).ready(function () {
    // Auto remover depois de 3 segundos (3000 ms)
    setTimeout(function () {
        $('.alert-message').fadeOut('slow');
    }, 3000);

    // Fechar ao clicar no botão
    $('.alert-message .close').on('click', function () {
        $(this).closest('.alert-message').fadeOut('slow');
    });
});

