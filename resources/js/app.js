import './bootstrap';
import '../css/app.css'
import tinymce from 'tinymce/tinymce';
import 'tinymce/icons/default';
import 'tinymce/themes/silver';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/link';
import 'tinymce/plugins/image';
import 'tinymce/plugins/table';
import 'tinymce/plugins/code';

import Alpine from 'alpinejs';
import darkMode from './darkMode.js';

window.Alpine = Alpine;
Alpine.data('darkMode', darkMode);

Alpine.start();

window.initTinyMCE = () => {
    tinymce.init({
        entity_encode: 'raw',
        language: 'pt_BR',
        selector: '#editor',

        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        height: 300,
        images_upload_url: uploadImageUrl,
        skin: window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oxide-dark' : 'oxide', // Alterna o tema
        content_css: window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : '', // Alterna o estilo do conteúdo

        setup: (editor) => {
            // Observa alterações no tema do sistema
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');
            prefersDark.addEventListener('change', (e) => {
                const isDarkMode = e.matches;
                editor.settings.skin = isDarkMode ? 'oxide-dark' : 'oxide';
                editor.settings.content_css = isDarkMode ? 'dark' : '';
                editor.destroy(); // Destroi o editor atual
                tinymce.init(editor.settings); // Reinicia o editor com as novas configurações
            });
        },

    });
};

// Inicialize após o DOM estar carregado
document.addEventListener('DOMContentLoaded', () => {
    window.initTinyMCE();
});



